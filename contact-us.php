<?php
$page_title = 'Contact — Calisto Technocast';
$page_desc  = 'Contact Calisto Technocast: sales, purchase and production lines, email and address.';
include 'includes/header.php';
?>

<section class="phero" style="min-height:70svh">
  <div class="phero-media"><img id="heroImg" src="assets/images/contact-us.jpg" alt="Contact Calisto Technocast"></div>
  <div class="phero-in">
    <div class="crumbs fade"><a href="index.php">Home</a><i>/</i><span>Contact</span></div>
    <h1 class="serif"><span class="line"><span>Let's cast</span></span><span class="line"><span><em>something.</em></span></span></h1>
    <div class="phero-foot fade">
      <p>Send us a drawing, a specification or just a question. Our sales team answers every enquiry.</p>
      <span class="pidx">Rajkot · Gujarat · India</span>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap contact">
    <div>
      <span class="eyebrow rv">01 — Get in touch</span>
      <h2 class="h2 serif rv d1" style="margin:22px 0 50px">Send a <em>message.</em></h2>
      <form class="form rv d2" id="contactForm" action="includes/send-mail.php" method="post" novalidate>
        <div class="f"><input id="fn" name="first_name" placeholder=" " required maxlength="60" autocomplete="given-name"><label for="fn">First name</label><span class="f-err" id="err-first_name" role="alert"></span></div>
        <div class="f"><input id="ln" name="last_name" placeholder=" " required maxlength="60" autocomplete="family-name"><label for="ln">Last name</label><span class="f-err" id="err-last_name" role="alert"></span></div>
        <div class="f"><input id="ph" name="phone" type="tel" placeholder=" " maxlength="25" autocomplete="tel"><label for="ph">Phone</label><span class="f-err" id="err-phone" role="alert"></span></div>
        <div class="f"><input id="em" name="email" type="email" placeholder=" " required maxlength="120" autocomplete="email"><label for="em">Email</label><span class="f-err" id="err-email" role="alert"></span></div>
        <div class="f full"><input id="sb" name="subject" placeholder=" " maxlength="150"><label for="sb">Subject — e.g. CF8M valve body, 2 kg</label><span class="f-err" id="err-subject" role="alert"></span></div>
        <div class="f full"><textarea id="ms" name="message" placeholder=" " required maxlength="3000"></textarea><label for="ms">Tell us about the part: grade, weight, quantity</label><span class="f-err" id="err-message" role="alert"></span></div>
        <div class="hp" aria-hidden="true"><label>Leave this field empty<input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>
        <div class="f full f-captcha"><div id="recaptchaBox" data-sitekey="<?= htmlspecialchars((require __DIR__ . '/includes/config.php')['recaptcha']['site_key'], ENT_QUOTES) ?>"></div><span class="f-err" id="err-recaptcha" role="alert"></span></div>
        <div><button type="submit" class="btn btn-solid">Send message <span class="arr">→</span></button></div>
        <div class="form-status" id="formStatus" role="status" aria-live="polite" hidden></div>
      </form>
    </div>
    <div>
      <span class="eyebrow rv">02 — Keep in touch</span>
      <p class="rv d1" style="color:var(--mute);margin:26px 0 40px">Calisto Technocast Pvt. Ltd. is an investment-casting manufacturer committed to precision in a fast-growing market, based in Rajkot, Gujarat, one of India's busiest industrial hubs.</p>
      <div class="lines rv d2">
        <a href="tel:+919033480393"><span>Sales</span><b>+91 90334 80393</b></a>
        <a href="tel:+919601450200"><span>Purchase / Accounts</span><b>+91 96014 50200</b></a>
        <a href="tel:+917405546080"><span>Production</span><b>+91 74055 46080</b></a>
        <a href="mailto:info@calistotechnocast.com"><span>Email</span><b>info@calistotechnocast.com</b></a>
        <div><span>Works</span><b style="font-size:17px;line-height:1.5;max-width:30ch">Survey No. 55, Plot No. 10, Shreeji Industrial‑2, Rajkot–Gondal National Highway, Vil. Pipaliya, Tal. Gondal, Dist. Rajkot, Gujarat</b></div>
      </div>
    </div>
  </div>
  <div class="wrap">
    <div class="map rv"><iframe title="Calisto Technocast on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3696.954826070515!2d70.76576518549923!3d22.089542098532885!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39583703be5f3d6b%3A0x6fae61709e85e692!2sCalisto%20Technocast%20Pvt.%20Ltd.!5e0!3m2!1sen!2sin!4v1791453932593!5m2!1sen!2sin"></iframe></div>
  </div>
</section>

<script src="https://www.google.com/recaptcha/api.js?onload=onRecaptchaLoad&render=explicit" async defer></script>
<script src="js/contact.js"></script>

<?php include 'includes/footer.php'; ?>
