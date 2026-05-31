</div> <footer class="bg-dark text-white-50 text-center py-4" style="position: absolute; bottom: 0; left: 0; width: 100%; height: 6 0px;">
    <div class="container">
        <small>&copy; 2026 PINArt - Built for Seng216</small>
    </div>
</footer>

<?php 
// GÜVENLİK FİLTRESİ: Sadece kullanıcı giriş yaptıysa çerez onay kutusunu ve scriptini sayfaya bas
if (isset($_SESSION['user_id'])): 
?>
<div id="cookieBanner" class="position-fixed bottom-0 start-0 w-100 p-3 bg-dark text-white shadow-lg d-none" style="z-index: 1060; border-top: 2px solid #fa314a;">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-center gap-3">
        <div>
            <h5 class="mb-1 text-warning">🍪 Cookie Approval / Çerez Politikası</h5>
            <p class="mb-0 small text-secondary">
                We use cookies to improve your digital art experience on PINArt. Do you accept our cookie policy?
            </p>
        </div>
        <div class="flex-shrink-0">
            <button id="btnAcceptCookie" class="btn btn-sm btn-light px-4 fw-bold rounded-pill">Accept / Kabul Et</button>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const cookieBanner = document.getElementById("cookieBanner");
    const btnAcceptCookie = document.getElementById("btnAcceptCookie");
    
    const cookies = document.cookie;
    
    if (!cookies.includes("cookie_approved=1")) {
        cookieBanner.classList.remove("d-none");
    }

    btnAcceptCookie.addEventListener("click", function() {
        fetch("./cookie_api.php", {
            method: "POST"
        })
        .then(response => response.text())
        .then(data => {
            if (data.trim() === "success") {
                document.cookie = "cookie_approved=1; max-age=" + (86400 * 30) + "; path=/";
                cookieBanner.classList.add("d-none");
            } else {
                console.error("API Error: ", data);
            }
        })
        .catch(err => console.error("Cookie AJAX Hatası:", err));
    });
});
</script>
<?php endif; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body> 
</html> 