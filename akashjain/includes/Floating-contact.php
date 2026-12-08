<?php
// Floating WhatsApp + Call buttons (bottom-right). Included from includes/foot.php.
// Edit the two numbers below.
$fcPhone    = '+918800110086';   // for the tel: link (country code, no spaces)
$fcWhatsapp = '918800110086';    // country code + number, no + or spaces
$fcMessage  = 'Hello Dr. Akash Jain, I would like to book an appointment.';
?>
<style>
.fc-float{position:fixed;right:18px;bottom:20px;z-index:9991;display:flex;flex-direction:column;gap:12px;align-items:center}
.fc-float a{position:relative;width:56px;height:56px;border-radius:50%;display:flex;align-items:center;justify-content:center;color:#fff;font-size:26px;text-decoration:none;box-shadow:0 6px 18px rgba(0,0,0,.28);transition:transform .25s ease,box-shadow .25s ease}
.fc-float a:hover{transform:scale(1.1);box-shadow:0 10px 24px rgba(0,0,0,.34);color:#fff}
.fc-float .fc-wa{background:#25D366}
.fc-float .fc-call{background:#008e7e}
.fc-float .fc-wa::before,.fc-float .fc-call::before{content:'';position:absolute;inset:0;border-radius:50%;background:inherit;z-index:-1;animation:fcPulse 2s ease-out infinite}
.fc-float .fc-call::before{animation-delay:1s}
@keyframes fcPulse{0%{transform:scale(1);opacity:.55}100%{transform:scale(1.7);opacity:0}}
.fc-float .fc-tip{position:absolute;right:68px;top:50%;transform:translateY(-50%);background:#082F2E;color:#fff;font-size:13px;font-weight:600;white-space:nowrap;padding:6px 12px;border-radius:999px;opacity:0;pointer-events:none;transition:opacity .2s ease}
.fc-float a:hover .fc-tip{opacity:1}
@media (max-width:575px){.fc-float{right:12px;bottom:14px;gap:10px}.fc-float a{width:50px;height:50px;font-size:23px}.fc-float .fc-tip{display:none}}
@media (prefers-reduced-motion:reduce){.fc-float a::before{animation:none!important}}
</style>
<div class="fc-float">
    <a class="fc-wa" href="https://wa.me/<?= htmlspecialchars($fcWhatsapp, ENT_QUOTES, 'UTF-8') ?>?text=<?= rawurlencode($fcMessage) ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <i class="fa-brands fa-whatsapp" aria-hidden="true"></i><span class="fc-tip">WhatsApp</span>
    </a>
    <a class="fc-call" href="tel:<?= htmlspecialchars($fcPhone, ENT_QUOTES, 'UTF-8') ?>" aria-label="Call us">
        <i class="fa-solid fa-phone" aria-hidden="true"></i><span class="fc-tip">Call Now</span>
    </a>
</div>
