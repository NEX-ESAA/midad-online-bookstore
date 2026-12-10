{{-- Applies the saved theme (or the system one) before the page paints, so there is no light flash. --}}
<script>
    document.documentElement.classList.toggle('dark', localStorage.getItem('theme') === 'dark'
        || (!localStorage.getItem('theme') && matchMedia('(prefers-color-scheme: dark)').matches));
</script>
