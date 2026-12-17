    </main>
    <?php if (!empty($_SESSION['flash'])): ?>
        <div id="toast" class="toast show" role="status"><?= e($_SESSION['flash']) ?></div>
        <?php unset($_SESSION['flash']); ?>
    <?php endif; ?>
    <script src="amana.js"></script>
</body>
</html>
