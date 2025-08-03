<footer class="footer">
        <div class="container">
            <p>&copy; <?= date('Y') ?> Layanan Pengaduan. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
<?php
if(isset($koneksi)){
    mysqli_close($koneksi);
}
?>