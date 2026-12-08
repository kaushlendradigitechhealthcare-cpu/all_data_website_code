<?php
// Floating chat launcher (bottom-left on every page). Included from foot.php.
$__c    = require __DIR__ . '/site-config.php';
$__chat = [
    'brand'    => $__c['brand'],
    'doctor'   => $__c['doctor'],
    'phone'    => $__c['phone'],
    'phoneTel' => $__c['phone_tel'],
    'whatsapp' => $__c['whatsapp'],
    'email'    => $__c['email'],
    'hours'    => $__c['hours'],
    'address'  => $__c['address'],
];
?>
<!-- Floating Chat Start -->
<div id="nc-chat" class="nc-chat">
	<button type="button" id="nc-chat-toggle" class="nc-chat__toggle" aria-label="Chat with <?= htmlspecialchars($__c['brand'], ENT_QUOTES, 'UTF-8') ?>" aria-expanded="false" aria-controls="nc-chat-panel">
		<svg class="nc-chat__icon-open" viewBox="0 0 32 32" width="30" height="30" aria-hidden="true" focusable="false">
			<path d="M16 4C9.4 4 4 8.7 4 14.5c0 3.2 1.6 6 4.2 8L7 27.5l5.2-2.6c1.2.3 2.5.5 3.8.5 6.6 0 12-4.7 12-10.5S22.6 4 16 4z" fill="currentColor"/>
			<circle cx="11" cy="14.5" r="1.6" fill="#1C1C1D"/><circle cx="16" cy="14.5" r="1.6" fill="#1C1C1D"/><circle cx="21" cy="14.5" r="1.6" fill="#1C1C1D"/>
		</svg>
		<svg class="nc-chat__icon-close" viewBox="0 0 24 24" width="26" height="26" aria-hidden="true" focusable="false">
			<path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" fill="none"/>
		</svg>
	</button>

	<section id="nc-chat-panel" class="nc-chat__panel" role="dialog" aria-label="Chat with <?= htmlspecialchars($__c['brand'], ENT_QUOTES, 'UTF-8') ?>" hidden>
		<header class="nc-chat__head">
			<span class="nc-chat__avatar" aria-hidden="true"><?= htmlspecialchars(mb_substr(preg_replace('/^Dr\.?\s*/i', '', $__c['doctor']), 0, 1), ENT_QUOTES, 'UTF-8') ?></span>
			<span class="nc-chat__who">
				<strong><?= htmlspecialchars($__c['doctor'], ENT_QUOTES, 'UTF-8') ?></strong>
				<small><?= htmlspecialchars($__c['brand'], ENT_QUOTES, 'UTF-8') ?> - Kidney care</small>
			</span>
			<span class="nc-chat__status">Online</span>
		</header>

		<div id="nc-chat-log" class="nc-chat__log" aria-live="polite"></div>

		<div class="nc-chat__quick" id="nc-chat-quick">
			<button type="button" data-action="appointment">Appointment</button>
			<button type="button" data-action="contact">Contact number</button>
			<a id="nc-chat-wa" href="#" target="_blank" rel="noopener">WhatsApp</a>
			<button type="button" data-action="services">Services</button>
		</div>

		<form id="nc-chat-form" class="nc-chat__form" autocomplete="off">
			<label for="nc-chat-input" class="nc-chat__sr">Type your question</label>
			<input id="nc-chat-input" type="text" maxlength="200" placeholder="Type a question or pick an option...">
			<button type="submit">Send</button>
		</form>
		<p class="nc-chat__note">For emergencies call 112 or visit the nearest hospital.</p>
	</section>
</div>
<script>window.NC_CHAT = <?= json_encode($__chat, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP) ?>;</script>
<script src="js/chatbot.js?v=1" defer></script>
<!-- Floating Chat End -->
