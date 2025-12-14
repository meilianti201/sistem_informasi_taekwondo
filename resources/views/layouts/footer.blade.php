<footer class="bg-green border-top border-success mt-auto" role="contentinfo">
    <div class="container-fluid py-3 d-flex justify-content-center align-items-center small">
        <div>
            &copy; <span id="footerYear"></span> {{ config('app.name', 'Akademi Hastinapura Taekwondo') }}
        </div>
    </div>
</footer>

@push('script')
    <script>
        document.getElementById('footerYear').textContent = new Date().getFullYear();
    </script>
@endpush
