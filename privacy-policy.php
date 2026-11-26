<?php

require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/content.php';

$contact = site_content()['contact'];

$page_context = [
  'type' => 'privacy',
  'canonical_path' => 'privacy-policy.php',
  'title' => $site_name . ' | ' . trans('privacy.title'),
  'description' => trans('meta.description'),
  'localized' => false,
];

include __DIR__ . '/includes/header.php';
?>
<div class="page-index">
<?php include __DIR__ . '/includes/navbar.php'; ?>

<div class="container privacy-policy-content">
    <header>
      <p class="fs-1">Privacy Policy</p>
      <p class="meta"><strong>Last updated:</strong> July 2026</p>
      <p>Visualz Studio is based in Portugal and processes personal data in accordance with the General Data Protection Regulation (EU) 2016/679 (GDPR) and applicable Portuguese data protection rules. This Privacy Policy explains what data we may process, why we process it, how long we keep it, and which rights you can exercise when using <a href="<?= htmlspecialchars(base_url()) ?>"><?= htmlspecialchars(parse_url(base_url(), PHP_URL_HOST) ?? 'visualz-studio.com') ?></a>.</p>
    </header>

    <section id="controller-details">
      <p class="fs-2">1. Data Controller</p>
      <p>The controller responsible for personal data processed through this Website is <strong>Visualz Studio</strong>.</p>
      <p><strong>Contact email:</strong> <a href="mailto:<?= htmlspecialchars($contact['email']) ?>"><?= htmlspecialchars($contact['email']) ?></a><br />
         <strong>Business address:</strong> <?= htmlspecialchars($contact['address']) ?><br />
         <strong>Phone:</strong> <a href="tel:<?= htmlspecialchars($contact['phone']) ?>"><?= htmlspecialchars($contact['phone_label']) ?></a></p>
    </section>

    <section id="information-we-collect">
      <p class="fs-2">2. Categories of Personal Data We May Process</p>
      <p>We apply a data minimization approach. Depending on how you interact with the Website, we may process:</p>
      <ul>
        <li><strong>Technical and usage data</strong> such as IP address, browser type, device information, referring pages, and page interaction data, where server logs or analytics are used.</li>
        <li><strong>Contact data</strong> such as your name, email address, phone number, or message content if you contact us directly by email, phone, social media, or another communication channel.</li>
        <li><strong>Appointment-related identifiers</strong> that may be shared with us by our booking partner only to the extent necessary to manage appointments and customer service.</li>
      </ul>
      <p>We do <strong>not</strong> intentionally request special categories of personal data through this Website, and we do not require account registration to browse the site.</p>
    </section>

    <section id="legal-basis">
      <p class="fs-2">3. Legal Bases for Processing</p>
      <p>Under the GDPR, we process personal data only when a valid legal basis applies. Depending on the situation, we may rely on:</p>
      <ul>
        <li><strong>Performance of pre-contractual steps or a contract</strong>, for example when handling appointment requests or customer support connected to a booking.</li>
        <li><strong>Legitimate interests</strong>, such as protecting the Website, preventing misuse, improving service quality, and responding to business enquiries.</li>
        <li><strong>Consent</strong>, where this is specifically requested, for example for optional cookies or analytics tools if enabled.</li>
        <li><strong>Legal obligations</strong>, when we must retain or disclose certain information under applicable law.</li>
      </ul>
    </section>

    <section id="purposes-of-processing">
      <p class="fs-2">4. Why We Use Personal Data</p>
      <p>We may process personal data for the following purposes:</p>
      <ul>
        <li>Providing information about our services and responding to requests.</li>
        <li>Managing appointments, cancellations, and related customer support.</li>
        <li>Maintaining Website functionality, security, and availability.</li>
        <li>Improving Website content, performance, and user experience.</li>
        <li>Complying with legal, tax, accounting, or regulatory obligations where applicable.</li>
      </ul>
    </section>

    <section id="cookies-analytics">
      <p class="fs-2">6. Cookies and Analytics</p>
      <p>This Website may use essential technical cookies and may also use analytics or embedded content tools, where enabled. These technologies can help us understand Website performance, maintain security, and improve usability.</p>
      <p>Where non-essential cookies or analytics are used, they should be deployed only on the basis of an appropriate legal basis, including consent where required. You can also manage cookies through your browser settings.</p>
    </section>

    <section id="retention-periods">
      <p class="fs-2">7. Data Retention</p>
      <p>We keep personal data only for as long as necessary for the purpose for which it was collected, including to respond to requests, manage appointments, comply with legal obligations, resolve disputes, and enforce our rights.</p>
      <p>Retention periods may vary depending on the type of data and applicable legal requirements. When data is no longer required, we aim to delete it or anonymize it securely.</p>
    </section>

    <section id="international-transfers">
      <p class="fs-2">8. International Data Transfers</p>
      <p>Some service providers we use may process data outside Portugal or the European Economic Area. Where that happens, we expect such transfers to be protected by appropriate safeguards under applicable law, such as adequacy decisions, contractual safeguards, or equivalent protective measures.</p>
    </section>

    <section id="data-security">
      <p class="fs-2">9. Security Measures</p>
      <p>We take reasonable technical and organizational measures to protect personal data against unauthorized access, misuse, disclosure, alteration, or loss. These measures may include access controls, limited data access, secure service providers, and operational safeguards appropriate to the nature of the data processed.</p>
      <p>Even so, no internet-based system is completely secure, and we cannot guarantee absolute security in all circumstances.</p>
    </section>

    <section id="your-rights">
      <p class="fs-2">10. Your Rights Under the GDPR</p>
      <p>If you are in the European Union or otherwise protected by applicable data protection law, you may have the right to:</p>
      <ul>
        <li>Request access to the personal data we hold about you.</li>
        <li>Request rectification of inaccurate or incomplete data.</li>
        <li>Request erasure of your data where the legal conditions are met.</li>
        <li>Request restriction of processing in certain situations.</li>
        <li>Object to processing based on legitimate interests.</li>
        <li>Receive your data in a structured, commonly used format where the right to portability applies.</li>
        <li>Withdraw consent at any time where processing is based on consent, without affecting prior lawful processing.</li>
      </ul>
      <p>To exercise these rights, please contact us at <a href="mailto:<?= htmlspecialchars($contact['email']) ?>"><?= htmlspecialchars($contact['email']) ?></a>. We may need to verify your identity before responding to certain requests.</p>
    </section>

    <section id="complaints">
      <p class="fs-2">11. Right to Lodge a Complaint</p>
      <p>If you believe your personal data has been processed unlawfully, you have the right to lodge a complaint with the competent supervisory authority. In Portugal, that authority is the <strong>Comissao Nacional de Protecao de Dados (CNPD)</strong>.</p>
      <p>You can find more information at <a href="https://www.cnpd.pt" target="_blank" rel="noopener noreferrer">https://www.cnpd.pt</a>.</p>
    </section>

    <section id="links-to-other-websites">
      <p class="fs-2">12. External Links and Third-Party Services</p>
      <p>Our Website may contain links to external sites or embedded services, including social media, maps, and appointment providers. We are not responsible for the content, security, or privacy practices of those third-party services, and you should review their own policies before sharing personal data with them.</p>
    </section>

    <section id="changes-to-this-policy">
      <p class="fs-2">13. Changes to This Policy</p>
      <p>We may update this Privacy Policy from time to time to reflect operational, legal, or regulatory changes. The current version will always be published on this page with the updated revision date.</p>
    </section>

    <section id="contact-us">
      <p class="fs-2">14. Contact Us</p>
      <div class="contact">
        <p>If you have any questions about this Privacy Policy or about how we process personal data, please contact us at:</p>
        <p><strong>Email:</strong> <a href="mailto:<?= htmlspecialchars($contact['email']) ?>"><?= htmlspecialchars($contact['email']) ?></a><br />
           <strong>Phone:</strong> <a href="tel:<?= htmlspecialchars($contact['phone']) ?>"><?= htmlspecialchars($contact['phone_label']) ?></a><br />
           <strong>Address:</strong> <?= htmlspecialchars($contact['address']) ?></p>
      </div>
    </section>
</div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>