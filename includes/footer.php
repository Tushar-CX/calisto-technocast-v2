<?php /* Shared footer + light/dark toggle + scripts. */ ?>
<footer>
  <div class="wrap">
    <div class="f-grid">
      <div class="f-brand">
        <img src="assets/images/footer-logo.svg" alt="Calisto Technocast" style="height:52px;width:auto">
        <p>Precision lost-wax investment castings in stainless, alloy and non-alloy steels for OEMs worldwide.</p>
      </div>
      <div><h5>Company</h5><ul><li><a href="about.php">About</a></li><li><a href="our-process.php">Process</a></li><li><a href="products.php">Products</a></li><li><a href="machine-shop.php">Machine Shop</a></li><li><a href="calisto-moments.php">Calisto Moments</a></li></ul></div>
      <div><h5>Quality</h5><ul><li><a href="quality-standards.php">Quality Standards</a></li><li><a href="alloys-handled.php">Alloys Handled</a></li><li><a href="certificates.php">Certificates</a></li><li><a href="contact-us.php">Contact</a></li></ul></div>
      <div><h5>Works</h5><ul><li><a href="tel:+919033480393">+91 90334 80393</a></li><li><a href="mailto:info@calistotechnocast.com">info@calistotechnocast.com</a></li><li style="color:var(--mute);line-height:1.7;margin-top:6px">Survey No. 55, Plot No. 10, Shreeji Industrial‑2, Rajkot–Gondal National Highway, Vil. Pipaliya, Tal. Gondal, Dist. Rajkot, Gujarat, India</li></ul></div>
    </div>
    <div class="f-big" aria-hidden="true">Calisto</div>
    <div class="f-bottom"><span>© 2026 Calisto Technocast Pvt. Ltd.</span><span>Pouring fidelity in casting.</span></div>
  </div>
</footer>

<button class="theme-toggle" id="themeToggle" type="button" aria-pressed="false" aria-label="Switch theme"><span class="tt-track"><span class="tt-knob"></span></span><span class="tt-label">Light</span></button>

<script src="js/site.js"></script>
<script>
// highlight the current page in the menu
(function(){
  var file=location.pathname.split('/').pop()||'index.php';
  document.querySelectorAll('#nav .links a, #mnav a').forEach(function(a){
    if(a.querySelector('em'))return;
    if(a.getAttribute('href')===file)a.classList.add('active');
  });
  if(file==='alloys-handled.php'){var d=document.querySelector('#nav .dd > a');if(d)d.classList.add('active');}
})();
</script>
</body>
</html>
