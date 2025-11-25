<style>
    .footer {
    background: #0d6efd;
    /* Latar belakang footer warna biru */
    color: #ffffff;
    padding: 24px 0;
    text-align: center;
}

[data-theme="dark"] .footer {
    background: #00245e;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0 0 12px;
    display: flex;
    justify-content: center;
    gap: 24px;
}

.footer-links a {
    color: #ffffff;
    /* List di footer berwarna hitam */
    text-decoration: none;
    font-weight: 500;
}

.footer-links a:hover {
    text-decoration: underline;
}
</style>
<footer class="footer">
    <div class="container">
        <ul class="footer-links">
            <li><a href="#" aria-label="Whatsapp">Whatsapp</a></li>
            <li><a href="#" aria-label="Instagram">Instagram</a></li>
            <li><a href="#" aria-label="About">About</a></li>
            <li><a href="#" aria-label="Terms & Privacy">Terms & Privacy</a></li>
        </ul>
        <small>© <span id="year"></span> fiLAP</small>
    </div>
</footer>

<script>
    if(document.getElementById("year")) {
        document.getElementById("year").textContent = new Date().getFullYear();
    }
</script>