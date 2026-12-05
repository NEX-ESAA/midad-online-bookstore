"""Look up English-edition books on Open Library: ISBN-13, publisher, pages, cover. Writes ol.json + covers/<n>.jpg."""
import json, sys, time, urllib.parse, urllib.request, pathlib
sys.path.insert(0, str(pathlib.Path(__file__).parent))
from catalog import BOOKS

OUT = pathlib.Path(__file__).parent
(OUT / "covers").mkdir(exist_ok=True)
UA = {"User-Agent": "MidadSeedFetcher/1.0 (graduation project demo)"}

def get(url, binary=False):
    req = urllib.request.Request(url, headers=UA)
    with urllib.request.urlopen(req, timeout=30) as r:
        data = r.read()
    time.sleep(0.7)
    return data if binary else json.loads(data)

result = json.loads((OUT / "ol.json").read_text()) if (OUT / "ol.json").exists() else {}
for i, b in enumerate(BOOKS):
    query = b[5]
    if not query or str(i) in result:
        continue
    try:
        s = get("https://openlibrary.org/search.json?" + urllib.parse.urlencode(
            {"q": query, "fields": "title,author_name,cover_edition_key,cover_i,editions,editions.key,editions.isbn,editions.cover_i,editions.publisher,editions.number_of_pages_median", "limit": 5}))
        hit = None
        for doc in s.get("docs", []):
            if not doc.get("cover_edition_key"):
                continue
            ed = get(f"https://openlibrary.org/books/{doc['cover_edition_key']}.json")
            isbns = ed.get("isbn_13") or []
            if not isbns and ed.get("isbn_10"):
                isbns = ["978" + ed["isbn_10"][0][:9]]  # converted below with checksum
            if not isbns or not ed.get("covers"):
                continue
            isbn = isbns[0].replace("-", "")
            if len(isbn) == 12 or (len(isbn) == 13 and not ed.get("isbn_13")):
                d = isbn[:12]
                isbn = d + str((10 - sum(int(c) * (1 if k % 2 == 0 else 3) for k, c in enumerate(d)) % 10) % 10)
            img = get(f"https://covers.openlibrary.org/b/id/{ed['covers'][0]}-L.jpg", binary=True)
            if len(img) < 5000:  # placeholder / blank
                continue
            (OUT / "covers" / f"{i}.jpg").write_bytes(img)
            hit = {"isbn": isbn, "publisher": (ed.get("publishers") or [None])[0],
                   "pages": ed.get("number_of_pages"), "ol_edition": doc["cover_edition_key"]}
            break
        result[str(i)] = hit
        print(i, b[1], "->", hit and hit["isbn"], flush=True)
    except Exception as e:
        print(i, b[1], "ERROR", e, flush=True)
    (OUT / "ol.json").write_text(json.dumps(result, ensure_ascii=False, indent=1))
