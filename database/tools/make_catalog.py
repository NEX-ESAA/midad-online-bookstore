"""
Builds the offline seed catalogue for Midad (run once by the developer; results are committed).

Inputs : database/tools/catalog.py (titles, authors, prices, original descriptions)
         database/tools/ol.json + covers fetched from Open Library (database/tools/fetch_covers.py)
Outputs: database/data/books.json and public/images/covers/<isbn>.jpg

Books with a real Open Library cover keep that cover and its ISBN-13.
The rest get a generated cover (title + author, Arabic shaped with libraqm) and a demo ISBN
with a valid check digit under the 978-614 prefix; the README says these are sample values.
"""
import hashlib, json, pathlib, shutil, sys, textwrap
from PIL import Image, ImageDraw, ImageFont, features

ROOT = pathlib.Path(__file__).resolve().parents[2]
TOOLS = ROOT / "database" / "tools"
sys.path.insert(0, str(TOOLS))
from catalog import BOOKS, CATEGORIES  # noqa: E402

assert features.check("raqm"), "Pillow needs libraqm for Arabic shaping"
COVERS = ROOT / "public" / "images" / "covers"
COVERS.mkdir(parents=True, exist_ok=True)
FONT = str(ROOT / "public/fonts/Cairo.ttf")  # variable font: pick the weight by name
# Prices: the catalogue keeps its original base prices; shown in new Syrian pounds (2026 redenomination).
# shortcut: one fixed rate (about 125 SYP per USD in mid-2026), rounded to 50; update RATE if prices drift.
RATE = 33


def font(size, weight="Regular"):
    f = ImageFont.truetype(FONT, size, layout_engine=ImageFont.Layout.RAQM)
    f.set_variation_by_name(weight)
    return f


def syp(base_price):
    return max(50, round(base_price * RATE / 50) * 50)
OL = json.loads((TOOLS / "ol.json").read_text())
COLORS = {c[0]: c[4] for c in CATEGORIES}


def isbn13(prefix12: str) -> str:
    total = sum(int(c) * (1 if i % 2 == 0 else 3) for i, c in enumerate(prefix12))
    return prefix12 + str((10 - total % 10) % 10)


def demo_isbn(title: str) -> str:
    digits = str(int(hashlib.sha1(title.encode()).hexdigest(), 16))[:9]
    return isbn13("978614" + digits[:6])


def shade(hex_color: str, factor: float) -> tuple:
    r, g, b = (int(hex_color[i:i + 2], 16) for i in (1, 3, 5))
    return tuple(max(0, min(255, int(v * factor))) for v in (r, g, b))


def wrap(draw, text, font, width, direction):
    words, lines, line = text.split(), [], ""
    for w in words:
        test = (line + " " + w).strip()
        if draw.textlength(test, font=font, direction=direction) <= width:
            line = test
        else:
            if line:
                lines.append(line)
            line = w
    if line:
        lines.append(line)
    return lines


PALETTE = ["#1b2f4d", "#7a2e2e", "#2e5d4f", "#5b3a8b", "#8a5a14", "#24506b", "#3f4a55", "#6b2c4a", "#2f6b3a", "#4a3b2a"]


def make_cover(path, title, author, color, rtl, seed):
    """Deep colour (category colour or a palette colour), gold frame, geometric star, shaped title."""
    if seed % 3:
        color = PALETTE[(seed * 7) % len(PALETTE)]
    W, H = 600, 900
    img = Image.new("RGB", (W, H), shade(color, 1.0))
    d = ImageDraw.Draw(img)
    # vertical gradient
    top, bottom = shade(color, 1.15), shade(color, 0.6)
    for y in range(H):
        t = y / H
        d.line([(0, y), (W, y)], fill=tuple(int(top[i] * (1 - t) + bottom[i] * t) for i in range(3)))
    gold = (217, 169, 42)
    cream = (250, 247, 242)
    # spine shadow and frame
    d.rectangle([0, 0, 18, H], fill=shade(color, 0.45))
    d.rectangle([44, 44, W - 44, H - 44], outline=gold, width=3)
    d.rectangle([56, 56, W - 56, H - 56], outline=(*gold,), width=1)
    # ornament: geometric star (varies by seed)
    cx, cy, r = W // 2, 250, 64 + seed % 26
    import math
    points = (6, 8, 10, 12)[seed % 4]
    pts = []
    for k in range(points * 2):
        ang = math.pi / points * k
        rr = r if k % 2 == 0 else r * 0.55
        pts.append((cx + rr * math.cos(ang), cy + rr * math.sin(ang)))
    d.polygon(pts, outline=gold, width=3)
    d.ellipse([cx - 18, cy - 18, cx + 18, cy + 18], fill=gold)
    direction = "rtl" if rtl else "ltr"
    lang = "ar" if rtl else "en"
    # title
    size = 64
    while True:
        f_title = font(size, "Bold")
        lines = wrap(d, title, f_title, W - 160, direction)
        if len(lines) <= 3 or size <= 38:
            break
        size -= 6
    y = 420
    for line in lines:
        d.text((W // 2, y), line, font=f_title, fill=cream, anchor="mt", direction=direction, language=lang)
        y += int(size * 1.35)
    d.line([(W // 2 - 60, y + 14), (W // 2 + 60, y + 14)], fill=gold, width=3)
    f_author = font(34)
    d.text((W // 2, y + 44), author, font=f_author, fill=(242, 217, 138), anchor="mt", direction=direction, language=lang)
    f_brand = font(24)
    d.text((W // 2, H - 92), "مداد", font=f_brand, fill=(*gold,), anchor="mt", direction="rtl", language="ar")
    img.save(path, "JPEG", quality=86, optimize=True)


def main():
    out = []
    seen = set()
    for i, (cat, title, author, year, lang, query, price, desc) in enumerate(BOOKS):
        hit = OL.get(str(i))
        if hit:
            isbn = hit["isbn"]
            src = TOOLS / "covers" / f"{i}.jpg"
            dest = COVERS / f"{isbn}.jpg"
            img = Image.open(src).convert("RGB")
            img.thumbnail((600, 900))
            img.save(dest, "JPEG", quality=86, optimize=True)
            publisher, pages, source = hit.get("publisher"), hit.get("pages"), "openlibrary"
        else:
            isbn = demo_isbn(title)
            make_cover(COVERS / f"{isbn}.jpg", title, author, COLORS[cat], lang == "ar", i)
            publisher, pages, source = None, None, "generated"
        assert isbn not in seen, isbn
        seen.add(isbn)
        # Stable sample stock: a few low / out of stock to exercise inventory alerts.
        h = int(hashlib.md5(title.encode()).hexdigest(), 16)
        stock = [0, 2, 3][i % 3] if i % 11 == 4 else 8 + h % 40
        out.append({
            "category": cat, "title": title, "author": author, "published_year": year, "language": lang,
            "price": syp(price), "description": desc, "isbn": isbn, "publisher": publisher,
            "pages": pages or 160 + h % 480, "stock": stock, "cover": f"images/covers/{isbn}.jpg",
            "cover_source": source, "is_featured": i % 7 == 0,
        })
    data_dir = ROOT / "database" / "data"
    data_dir.mkdir(exist_ok=True)
    (data_dir / "books.json").write_text(json.dumps(out, ensure_ascii=False, indent=1))
    (data_dir / "categories.json").write_text(json.dumps(
        [{"slug": s, "name": ar, "name_en": en, "description": desc, "color": col} for s, ar, en, desc, col in CATEGORIES],
        ensure_ascii=False, indent=1))
    print(len(out), "books;", sum(b["cover_source"] == "openlibrary" for b in out), "real covers")


if __name__ == "__main__":
    main()
