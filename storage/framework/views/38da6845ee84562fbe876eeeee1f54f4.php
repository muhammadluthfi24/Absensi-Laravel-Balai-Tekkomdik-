<style>
.footer {
    background: #0b0b0b;
    color: #fff;
    padding: 70px 0 20px;
    margin-top: 80px;
    font-family: 'Poppins', sans-serif;
}

.footer .container {
    width: 90%;
    max-width: 1200px;
    margin: auto;
}

.footer-content {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr 1.5fr;
    gap: 50px;
}

.footer-logo img {
    width: 220px;
    margin-bottom: 20px;
}

.footer-logo h3{
    margin-bottom:15px;
    color:#fff;
}

.footer p {
    color: #bfbfbf;
    line-height: 1.8;
    font-size: 16px;
}

.footer h4 {
    color: #fff;
    margin-bottom: 20px;
    font-size: 28px;
}

.footer ul {
    list-style: none;
    padding: 0;
}

.footer ul li {
    margin-bottom: 15px;
}

.footer ul li a {
    color: #bfbfbf;
    text-decoration: none;
    transition: .3s;
    font-size:17px;
}

.footer ul li a:hover {
    color: #ff4040;
}

.contact {
    margin-top: 25px;
}

.contact strong {
    color: #fff;
}

.contact span {
    color: #ff4040;
}

.subscribe-form {
    display: flex;
    margin-top: 20px;
}

.subscribe-form input {
    flex: 1;
    padding: 16px;
    border: none;
    border-radius: 8px 0 0 8px;
    outline: none;
    font-size:15px;
}

.subscribe-form button {
    width: 70px;
    border: none;
    background: #ff4040;
    color: white;
    font-size: 22px;
    cursor: pointer;
    border-radius: 0 8px 8px 0;
    transition: .3s;
}

.subscribe-form button:hover {
    background: #ff2222;
}

.footer-bottom {
    text-align: center;
    margin-top: 60px;
    color: #bfbfbf;
    border-top: 1px solid rgba(255,255,255,.08);
    padding-top: 20px;
    font-size:15px;
}

@media(max-width:992px){

.footer-content{
grid-template-columns:1fr;
gap:40px;
text-align:center;
}

.subscribe-form{
justify-content:center;
}

}
</style>

<footer class="footer">

    <div class="container">

        <div class="footer-content">

            <div class="footer-logo">

                <!-- Ganti dengan logo perusahaan -->
               <a class="logo" href="//aduan.btkp-diy.or.id/">
                  <img src="//aduan.btkp-diy.or.id/theme/front/img/logo.png" alt="">
                </a>

                <p>
                    Website ini merupakan Sistem Informasi Absensi
                    yang digunakan untuk melakukan presensi masuk, pulang,
                    monitoring kehadiran, izin, cuti serta laporan absensi
                     secara online.
                </p>

                <div class="contact">
                    <p><strong>Email :</strong>info@btkp-diy.or.id</p>
                    <p><strong>Telp :</strong> <span>0274 517327</span></p>
                </div>

            </div>

            <div>

                <h4>Menu</h4>

                <ul>
                    <li><a href="#">Dashboard</a></li>
                    <li><a href="#">Absensi</a></li>
                    <li><a href="#">Riwayat</a></li>
                    <li><a href="#">Profil</a></li>
                </ul>

            </div>

            <div>

                <h4>Tautan</h4>

                <ul>
                    <li><a href="#">Tentang Kami</a></li>
                    <li><a href="#">Kontak</a></li>
                    <li><a href="#">Kebijakan Privasi</a></li>
                    <li><a href="#">Bantuan</a></li>
                </ul>

            </div>

            <div>

                <h4>Subscribe</h4>

                <p>Dapatkan informasi terbaru mengenai sistem absensi.</p>

                <form class="subscribe-form">

                    <input
                        type="email"
                        placeholder="Masukkan Email">

                    <button type="submit">
                        ➤
                    </button>

                </form>

            </div>

        </div>

        <div class="footer-bottom">
            © Copyright <?php echo e(date('Y')); ?> - Sistem Informasi Absensi.
            All Rights Reserved.
        </div>

    </div>

</footer><?php /**PATH C:\laragon\www\absensi-karyawan-gps-barcode\resources\views/components/sigsegv-core-dumped.blade.php ENDPATH**/ ?>