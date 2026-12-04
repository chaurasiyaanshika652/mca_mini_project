<footer class="text-center py-3 text-muted small">
    © <?= date('Y') ?> Smart Library Management System.
    All Rights Reserved.
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
if (typeof toggleSidebar !== 'function') {
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('show');
    }
}
</script>
</body>
</html>
