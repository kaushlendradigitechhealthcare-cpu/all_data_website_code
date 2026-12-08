<?php
// Floating chat widget (bottom-left). Included once from includes/foot.php,
// so it appears on every public page. Edit the values below.
$chatDoctor   = 'Dr. Akash Jain';
$chatSubtitle = 'Nephrologist & Kidney Care Specialist';
$chatPhone    = '+918800110086';      // digits with country code, used for tel: link
$chatWhatsapp = '918800110086';       // country code + number, no + or spaces
$chatLogo     = 'images/logo-icon.png'; // logo image shown in the chat header (change to your file)
?>
<style>
.ncw-fab{position:fixed;left:20px;bottom:20px;z-index:9999;width:60px;height:60px;border:2px solid #fff;border-radius:50%;background:#008e7e;color:#fff;cursor:pointer;box-shadow:0 6px 20px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;transition:transform .2s}
.ncw-fab:hover{transform:scale(1.07)}
.ncw-fab:focus-visible,.ncw-btn:focus-visible,.ncw-send:focus-visible{outline:3px solid #008e7e;outline-offset:2px}
.ncw-x:focus-visible{outline:3px solid #fff;outline-offset:2px}
.ncw-fab svg{width:30px;height:30px}
.ncw-fab .ncw-dot{position:absolute;top:4px;right:4px;width:12px;height:12px;background:#2ecc71;border:2px solid #fff;border-radius:50%}
.ncw-panel{position:fixed;left:20px;bottom:92px;z-index:9999;width:360px;max-width:calc(100vw - 40px);height:520px;max-height:calc(100vh - 120px);background:#fff;border-radius:14px;box-shadow:0 12px 40px rgba(0,0,0,.3);display:none;flex-direction:column;overflow:hidden;font-family:"Golos Text",sans-serif}
.ncw-panel.open{display:flex;animation:ncwIn .2s ease-out}
@keyframes ncwIn{from{opacity:0;transform:translateY(12px)}to{opacity:1;transform:none}}
.ncw-head{background:#008e7e;color:#fff;padding:14px 16px;display:flex;align-items:center;gap:12px;border-bottom:3px solid #fff}
.ncw-av{width:40px;height:40px;border-radius:50%;background:#fff;color:#008e7e;font-weight:700;border:2px solid #fff;overflow:hidden;flex:none;display:flex;align-items:center;justify-content:center}
.ncw-av img{width:100%;height:100%;object-fit:cover;display:block}
.ncw-head b{display:block;font-size:15px;line-height:1.2;color:#fff}
.ncw-head small{font-size:12px;color:#fff;opacity:.9;line-height:1.3;display:block}
.ncw-on{margin-left:auto;font-size:12px;color:#fff;white-space:nowrap}
.ncw-x{background:none;border:0;color:#fff;font-size:22px;cursor:pointer;padding:0 0 0 6px;line-height:1}
.ncw-body{flex:1;overflow-y:auto;padding:14px;background:#f1f9f8;display:flex;flex-direction:column;gap:10px}
.ncw-m{max-width:86%;padding:9px 12px;border-radius:12px;font-size:14px;line-height:1.45;color:#1C1C1D;word-wrap:break-word}
.ncw-m.bot{background:#fff;border:1px solid #cfe8e5;align-self:flex-start;border-bottom-left-radius:3px}
.ncw-m.me{background:#008e7e;color:#fff;align-self:flex-end;border-bottom-right-radius:3px}
.ncw-m a{color:#006f63;font-weight:600}
.ncw-opts{display:flex;flex-wrap:wrap;gap:8px;align-self:flex-start}
.ncw-btn{background:#fff;border:1px solid #008e7e;color:#008e7e;border-radius:20px;padding:7px 14px;font-size:13px;cursor:pointer;text-decoration:none;font-family:inherit}
.ncw-btn:hover{background:#008e7e;color:#fff}
.ncw-form{display:flex;gap:8px;padding:10px;border-top:1px solid #e4e4e4;background:#fff}
.ncw-form input{flex:1;min-width:0;border:1px solid #d5d5d5;border-radius:20px;padding:9px 14px;font-size:14px;font-family:inherit}
.ncw-form input:focus{outline:2px solid #008e7e;border-color:transparent}
.ncw-send{background:#008e7e;color:#fff;border:0;border-radius:20px;padding:0 18px;font-size:13px;font-weight:600;cursor:pointer;font-family:inherit}
@media (prefers-reduced-motion:reduce){.ncw-panel.open{animation:none}.ncw-fab{transition:none}}
@media (max-width:480px){.ncw-fab{left:12px;bottom:12px}.ncw-panel{left:10px;bottom:82px;max-width:calc(100vw - 20px)}}
</style>

<button class="ncw-fab" id="ncwFab" type="button" aria-label="Open chat" aria-expanded="false">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/><path d="M9 11h.01M12 11h.01M15 11h.01"/></svg>
  <span class="ncw-dot"></span>
</button>

<div class="ncw-panel" id="ncwPanel" role="dialog" aria-label="Chat with <?= htmlspecialchars($chatDoctor) ?>">
  <div class="ncw-head">
    <div class="ncw-av"><img src="<?= htmlspecialchars($chatLogo) ?>" alt="" onerror="this.parentNode.textContent='<?= htmlspecialchars(substr($chatDoctor, 4, 1) ?: 'N', ENT_QUOTES) ?>'"></div>
    <div><b><?= htmlspecialchars($chatDoctor) ?></b><small><?= htmlspecialchars($chatSubtitle) ?></small></div>
    <span class="ncw-on">Online</span>
    <button class="ncw-x" id="ncwClose" type="button" aria-label="Close chat">&times;</button>
  </div>
  <div class="ncw-body" id="ncwBody"></div>
  <form class="ncw-form" id="ncwForm" autocomplete="off">
    <input type="text" id="ncwInput" placeholder="Type a question or pick an option" aria-label="Your message">
    <button class="ncw-send" type="submit">Send</button>
  </form>
</div>

<script>
(function () {
  var PHONE = <?= json_encode($chatPhone) ?>, WA = <?= json_encode($chatWhatsapp) ?>;
  var fab = document.getElementById('ncwFab'), panel = document.getElementById('ncwPanel'),
      body = document.getElementById('ncwBody'), form = document.getElementById('ncwForm'),
      input = document.getElementById('ncwInput'), started = false;

  function toggle(open) {
    panel.classList.toggle('open', open);
    fab.setAttribute('aria-expanded', open);
    if (open) { if (!started) { started = true; greet(); } input.focus(); }
  }
  fab.onclick = function () { toggle(!panel.classList.contains('open')); };
  document.getElementById('ncwClose').onclick = function () { toggle(false); };
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggle(false); });

  function scroll() { body.scrollTop = body.scrollHeight; }
  function say(text, who) {
    var d = document.createElement('div'); d.className = 'ncw-m ' + who; d.textContent = text;
    body.appendChild(d); scroll(); return d;
  }
  function linkMsg(text, href, label) {
    var d = say(text + ' ', 'bot'), a = document.createElement('a');
    a.href = href; a.textContent = label; d.appendChild(a); scroll();
  }
  function opts(list) {
    var w = document.createElement('div'); w.className = 'ncw-opts';
    list.forEach(function (o) {
      var b = document.createElement(o.href ? 'a' : 'button');
      b.className = 'ncw-btn'; b.textContent = o.label;
      if (o.href) { b.href = o.href; if (o.blank) { b.target = '_blank'; b.rel = 'noopener'; } }
      else { b.type = 'button'; b.onclick = function () { ask(o.key, o.label); }; }
      w.appendChild(b);
    });
    body.appendChild(w); scroll();
  }
  var MENU = [
    { label: 'Appointment', key: 'appointment' }, { label: 'Contact Number', key: 'phone' },
    { label: 'WhatsApp', key: 'whatsapp' }, { label: 'Services', key: 'services' }
  ];
  function greet() {
    say('Hello! Welcome to NephroCare. I can help with appointments, contact details and our services. What would you like to know?', 'bot');
    opts(MENU);
  }

  function services() {
    say('Loading our services…', 'bot');
    var loading = body.lastChild;
    fetch('services-api.php').then(function (r) { return r.json(); }).then(function (d) {
      loading.remove();
      var list = (d && d.services) || [];
      if (!list.length) { linkMsg('You can see all our treatments here:', 'services.php', 'Our Services'); return; }
      say('We offer these services. Tap one to read more:', 'bot');
      opts(list.slice(0, 8).map(function (s) { return { label: s.name, href: 'service-single.php?slug=' + encodeURIComponent(s.slug) }; }));
    }).catch(function () { loading.remove(); linkMsg('You can see all our treatments here:', 'services.php', 'Our Services'); });
  }

  function reply(key) {
    switch (key) {
      case 'appointment': linkMsg('You can book an appointment using our contact form:', 'contact.php', 'Book appointment'); break;
      case 'phone': linkMsg('You can call us on', 'tel:' + PHONE, PHONE); break;
      case 'whatsapp': linkMsg('Chat with us on WhatsApp:', 'https://wa.me/' + WA, 'Open WhatsApp'); break;
      case 'services': services(); break;
      case 'about': linkMsg('Learn more about the doctor and clinic:', 'about.php', 'About us'); break;
      case 'blog': linkMsg('Read our kidney health articles:', 'blog.php', 'Blog'); break;
      case 'hello': say('Hello! How can I help you today?', 'bot'); opts(MENU); break;
      case 'thanks': say("You're welcome! Let us know if you need anything else.", 'bot'); break;
      default:
        say("Sorry, I didn't understand that. Please pick an option below, or call us and we will help.", 'bot'); opts(MENU);
    }
  }

  // Keyword intents. Order matters: first match wins. Add your own words here.
  var INTENTS = [
    ['hello',       /^\s*(h+i+|h+e+l+o+|hey+|hy+|hlo+|namaste|namaskar|good\s*(morning|afternoon|evening))\b/i],
    ['thanks',      /\b(thanks?|thank\s*you|thx|shukriya|dhanyavad)\b/i],
    ['appointment', /\b(appoint\w*|book\w*|consult\w*|visit|schedule|slot|timing|time)\b/i],
    ['whatsapp',    /\b(whats\s*app|wa)\b/i],
    ['phone',       /\b(phone|call|contact|number|mobile|address|location|where)\b/i],
    ['services',    /\b(service\w*|treat\w*|dialysis|kidney|stone|transplant|ckd|price|fee\w*|cost|surgery)\b/i],
    ['about',       /\b(about|doctor|dr\.?|akash|experience|qualification)\b/i],
    ['blog',        /\b(blog|article|tips|diet|news)\b/i]
  ];
  function ask(key, label) { say(label, 'me'); setTimeout(function () { reply(key); }, 250); }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var t = input.value.trim(); if (!t) return;
    input.value = ''; say(t, 'me');
    var key = 'default';
    for (var i = 0; i < INTENTS.length; i++) { if (INTENTS[i][1].test(t)) { key = INTENTS[i][0]; break; } }
    setTimeout(function () { reply(key); }, 300);
  });
})();
</script>