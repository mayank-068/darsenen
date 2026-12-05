<?php
declare(strict_types=1);

use Darsenne\View;

/**
 * @var View $view
 * @var array $legal
 * @var array $site
 * @var array $careers
 * @var array $breadcrumbs
 * @var string $activeTab
 * @var bool $isAvailable
 * @var ?array $submissionResult
 * @var string $csrfToken
 * @var string $submissionToken
 * @var array $old
 * @var array $errors
 */
$e = static fn (?string $v): string => View::e($v);
$copy = $legal['contact'];
$hiring = $careers['hiring_contact'];

$tabs = [
    'project' => ['label' => 'Project inquiry', 'action' => '/contact?tab=project'],
    'partnership' => ['label' => 'Partnerships & general', 'action' => '/contact?tab=partnership'],
    'recruiting' => ['label' => 'Recruiting questions', 'action' => '/contact?tab=recruiting'],
    'privacy' => ['label' => 'Privacy request', 'action' => '/contact?tab=privacy'],
];

$unavailableMessages = [
    'project' => 'Project inquiry form routing is not configured in this environment. Please contact your Darsenne representative directly.',
    'partnership' => 'Partnership form routing is not configured in this environment.',
    'recruiting' => 'Online recruiting form storage is temporarily unavailable. You can email ' . $hiring['name'] . ' directly at ' . $hiring['email'] . '.',
    'privacy' => 'Privacy request form routing is not configured in this environment.',
];

$tabIntro = [
    'project' => 'Tell us which stores, distributor feeds, or planning decisions you want to improve. Selecting a service or industry is optional and editable.',
    'partnership' => 'Reach out regarding technology collaborations, ecosystem introductions, or general non-client inquiries.',
    'recruiting' => 'Questions about the Business Operations Intern role or hiring process route directly to ' . $hiring['name'] . ' (' . $hiring['email'] . '). To submit an internship application with your résumé, please apply by email from the role page.',
    'privacy' => 'Request access, correction, or deletion of personal information submitted via this website.',
];
?>

<section class="page-header page-header--dark dark-band">
  <div class="container">
    <?= $view->partial('breadcrumbs', ['breadcrumbs' => $breadcrumbs]) ?>
    <div class="page-header__inner" style="margin-top: 1rem;">
      <span class="eyebrow"><?= $e($copy['eyebrow']) ?></span>
      <h1><?= $e($copy['headline']) ?></h1>
      <p class="lead"><?= $e($copy['supporting']) ?></p>
    </div>
  </div>
</section>

<section class="section">
  <div class="container contact-grid">
    <div>
      <nav class="route-tabs" aria-label="Inquiry categories">
        <?php foreach ($tabs as $key => $tab): ?>
          <a
            href="<?= $e($tab['action']) ?>"
            class="route-tab<?= $activeTab === $key ? ' is-active' : '' ?>"
            <?= $activeTab === $key ? 'aria-current="page"' : '' ?>
          >
            <?= $e($tab['label']) ?>
          </a>
        <?php endforeach; ?>
      </nav>

      <p style="margin-bottom: 1.25rem; color: var(--text-secondary);">
        <?= $e($tabIntro[$activeTab] ?? $tabIntro['project']) ?>
      </p>

      <?= $view->partial('inquiry-form', [
          'formType' => $activeTab,
          'actionUrl' => $tabs[$activeTab]['action'],
          'isAvailable' => $isAvailable,
          'submissionResult' => $submissionResult,
          'csrfToken' => $csrfToken,
          'submissionToken' => $submissionToken,
          'site' => $site,
          'old' => $old,
          'errors' => $errors,
          'unavailableMessage' => $unavailableMessages[$activeTab] ?? $unavailableMessages['project'],
          'submitLabel' => $activeTab === 'project' ? 'Submit project inquiry' : 'Send message',
          'messageLabel' => $activeTab === 'privacy' ? 'Details of your privacy request' : 'Brief description',
      ]) ?>
    </div>

    <aside style="display: grid; gap: 1.15rem;">
      <div class="card">
        <h3>Existing client?</h3>
        <p style="color: var(--text-secondary); font-size: 0.94rem;">
          For active engagements, use your agreed project support channel first—or review fallback instructions on Client Support.
        </p>
        <div>
          <a class="btn btn--secondary-light btn--sm" href="/client-support">Go to Client Support</a>
        </div>
      </div>

      <div class="card card--warm">
        <h3>Applying for the internship?</h3>
        <p style="color: var(--text-secondary); font-size: 0.94rem;">
          Applications for <strong>Business Operations Intern – Data &amp; Reporting</strong> are sent directly by email with your résumé attached to
          <strong><?= $e($hiring['name']) ?></strong>:
        </p>
        <div>
          <span class="code-chip"><?= $e($hiring['email']) ?></span>
        </div>
        <div>
          <a class="card__link" href="/careers/business-operations-intern">View role &amp; application instructions <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>

      <div class="card">
        <h3>Procurement &amp; security reviews</h3>
        <p style="color: var(--text-secondary); font-size: 0.94rem;">
          Review how we scope datasets, approved read-only access, and handover controls before our first technical call.
        </p>
        <div>
          <a class="card__link" href="/data-handling">Read Data Handling <span aria-hidden="true">&rarr;</span></a>
        </div>
      </div>
    </aside>
  </div>
</section>
