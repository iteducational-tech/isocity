<?php
require_once __DIR__ . '/../../app/config/database.php';
require_once __DIR__ . '/../../app/helpers/auth.php';
require_once __DIR__ . '/../../app/helpers/functions.php';
requireAdminLogin();

$db     = getDB();
$errors = [];

$settingMap = [
  'site_name'       => ['site_name'],
  'site_tagline'    => ['site_tagline'],
  'contact_email'   => ['contact_email', 'site_email'],
  'contact_phone'   => ['contact_phone', 'site_phone'],
  'contact_address' => ['contact_address', 'site_address'],
  'facebook_url'    => ['facebook_url', 'social_facebook'],
  'twitter_url'     => ['twitter_url', 'social_twitter'],
  'linkedin_url'    => ['linkedin_url', 'social_linkedin'],
  'instagram_url'   => ['instagram_url', 'social_instagram'],
  'youtube_url'     => ['youtube_url', 'social_youtube'],
  'site_logo'       => ['site_logo'],
];

// Load all current settings keyed by setting_key
$rows = $db->query('SELECT setting_key, setting_value FROM settings')->fetchAll();
$settings = [];
foreach ($rows as $r) {
    $settings[$r['setting_key']] = $r['setting_value'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid security token.';
    } else {
    $fields = [
      'site_name', 'site_tagline', 'contact_email', 'contact_phone',
      'contact_address', 'facebook_url', 'twitter_url', 'linkedin_url',
      'instagram_url', 'youtube_url',
    ];

        // Handle logo upload separately
        if (!empty($_FILES['site_logo']['name'])) {
            $result = uploadImage($_FILES['site_logo'], 'settings', 2);
            if ($result === false) {
                $errors[] = 'Logo upload failed. Use JPG/PNG/WebP under 2 MB.';
            } else {
                // Delete old logo if different
                $oldLogo = $settings['site_logo'] ?? '';
                if ($oldLogo && $oldLogo !== $result) deleteUploadedImage($oldLogo);
              $fields[] = 'site_logo';
                $_POST['site_logo'] = $result;
            }
        }

        if (empty($errors)) {
            $upsert = $db->prepare(
                'INSERT INTO settings (setting_key, setting_value)
                 VALUES (?, ?)
                 ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)'
            );
              foreach ($fields as $field) {
                $val = cleanInput($_POST[$field] ?? '');
                foreach ($settingMap[$field] ?? [$field] as $settingKey) {
                  $upsert->execute([$settingKey, $val]);
                  $settings[$settingKey] = $val;
                }
            }

            flashSuccess('Settings saved successfully.');
            header('Location: index.php');
            exit;
        }
    }
}

$pageTitle  = 'Settings';
$activeMenu = 'settings';
include __DIR__ . '/../includes/admin_header.php';

// Helper
function sv(array $settings, string $key): string {
  global $settingMap;

  foreach ($settingMap[$key] ?? [$key] as $candidate) {
    if (array_key_exists($candidate, $settings) && $settings[$candidate] !== '') {
      return htmlspecialchars((string)$settings[$candidate], ENT_QUOTES, 'UTF-8');
    }
  }

  return '';
}
?>

<div class="page-header">
  <div><h1>Site Settings</h1><p>Global configuration for ISO CITY website</p></div>
</div>

<?php if ($errors): ?>
<div class="alert alert-error">
  <ul style="padding-left:18px;margin:0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
</div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">
  <input type="hidden" name="csrf_token" value="<?= getCsrfToken() ?>">
  <div class="form-wrap">

    <!-- General -->
    <div class="form-section">
      <div class="form-section-head"><h3>General</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Site Name</label>
            <input type="text" name="site_name" class="form-control" value="<?= sv($settings, 'site_name') ?>">
          </div>
          <div class="form-group">
            <label>Site Tagline</label>
            <input type="text" name="site_tagline" class="form-control" value="<?= sv($settings, 'site_tagline') ?>">
          </div>
          <div class="form-group form-full">
            <label>Site Logo</label>
            <?php if (!empty($settings['site_logo'])): ?>
            <img src="<?= e(imgUrl($settings['site_logo'])) ?>" id="logo-preview"
                 style="height:60px;object-fit:contain;background:#f9fafb;padding:6px;border-radius:6px;border:1px solid #e5e7eb;margin-bottom:8px;display:block">
            <?php else: ?>
            <img id="logo-preview" src="" style="display:none;height:60px;margin-bottom:8px">
            <?php endif; ?>
            <input type="file" name="site_logo" class="form-control" accept="image/jpeg,image/png,image/webp"
                   data-preview="logo-preview">
            <span class="form-hint">Leave empty to keep current logo. PNG recommended.</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact -->
    <div class="form-section">
      <div class="form-section-head"><h3>Contact Information</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <div class="form-group">
            <label>Email</label>
            <input type="email" name="contact_email" class="form-control" value="<?= sv($settings, 'contact_email') ?>">
          </div>
          <div class="form-group">
            <label>Phone</label>
            <input type="text" name="contact_phone" class="form-control" value="<?= sv($settings, 'contact_phone') ?>">
          </div>
          <div class="form-group form-full">
            <label>Address</label>
            <textarea name="contact_address" class="form-control" rows="2"><?= sv($settings, 'contact_address') ?></textarea>
          </div>
        </div>
      </div>
    </div>

    <!-- Social Media -->
    <div class="form-section">
      <div class="form-section-head"><h3>Social Media</h3></div>
      <div class="form-section-body">
        <div class="form-grid">
          <?php
          $socials = [
              'facebook_url'  => 'Facebook URL',
              'twitter_url'   => 'Twitter / X URL',
              'linkedin_url'  => 'LinkedIn URL',
              'instagram_url' => 'Instagram URL',
              'youtube_url'   => 'YouTube URL',
          ];
          foreach ($socials as $key => $label): ?>
          <div class="form-group">
            <label><?= $label ?></label>
            <input type="url" name="<?= $key ?>" class="form-control"
                   value="<?= sv($settings, $key) ?>" placeholder="https://">
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <div>
      <button type="submit" class="btn btn-primary">Save Settings</button>
    </div>
  </div>
</form>

<?php include __DIR__ . '/../includes/admin_footer.php'; ?>
