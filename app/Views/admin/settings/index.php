<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Site Settings</h4>
        <p class="text-muted mb-0">Manage your website configuration</p>
    </div>
</div>

<form action="<?= base_url('admin/settings/update') ?>" method="post">
    <?= csrf_field() ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- General Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-gear me-2"></i>General Settings
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Site Name -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="site_name_en" class="form-label">Site Name (English)</label>
                            <input type="text" class="form-control" id="site_name_en" name="site_name_en" value="<?= esc($settings['site_name']['value_en'] ?? '') ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="site_name_ar" class="form-label">Site Name (Arabic)</label>
                            <input type="text" class="form-control" id="site_name_ar" name="site_name_ar" value="<?= esc($settings['site_name']['value_ar'] ?? '') ?>" dir="rtl">
                        </div>
                    </div>

                    <!-- Site Description -->
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label for="site_description_en" class="form-label">Site Description (English)</label>
                            <textarea class="form-control" id="site_description_en" name="site_description_en" rows="3"><?= esc($settings['site_description']['value_en'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="site_description_ar" class="form-label">Site Description (Arabic)</label>
                            <textarea class="form-control" id="site_description_ar" name="site_description_ar" rows="3" dir="rtl"><?= esc($settings['site_description']['value_ar'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Information -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-telephone me-2"></i>Contact Information
                    </h5>
                </div>
                <div class="card-body">
                    <!-- Email -->
                    <div class="mb-4">
                        <label for="contact_email" class="form-label">Contact Email</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="contact_email" name="contact_email" value="<?= esc($settings['contact_email']['value_en'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="mb-4">
                        <label for="contact_phone" class="form-label">Contact Phone</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-phone"></i></span>
                            <input type="text" class="form-control" id="contact_phone" name="contact_phone" value="<?= esc($settings['contact_phone']['value_en'] ?? '') ?>">
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="row mb-0">
                        <div class="col-md-6">
                            <label for="address_en" class="form-label">Address (English)</label>
                            <textarea class="form-control" id="address_en" name="address_en" rows="2"><?= esc($settings['address']['value_en'] ?? '') ?></textarea>
                        </div>
                        <div class="col-md-6">
                            <label for="address_ar" class="form-label">Address (Arabic)</label>
                            <textarea class="form-control" id="address_ar" name="address_ar" rows="2" dir="rtl"><?= esc($settings['address']['value_ar'] ?? '') ?></textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-share me-2"></i>Social Media Links
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="social_facebook" class="form-label">
                                <i class="bi bi-facebook text-primary me-1"></i> Facebook
                            </label>
                            <input type="url" class="form-control" id="social_facebook" name="social_facebook" value="<?= esc($settings['social_facebook']['value_en'] ?? '') ?>" placeholder="https://facebook.com/yourpage">
                        </div>
                        <div class="col-md-6">
                            <label for="social_twitter" class="form-label">
                                <i class="bi bi-twitter-x me-1"></i> Twitter/X
                            </label>
                            <input type="url" class="form-control" id="social_twitter" name="social_twitter" value="<?= esc($settings['social_twitter']['value_en'] ?? '') ?>" placeholder="https://twitter.com/yourhandle">
                        </div>
                        <div class="col-md-6">
                            <label for="social_instagram" class="form-label">
                                <i class="bi bi-instagram text-danger me-1"></i> Instagram
                            </label>
                            <input type="url" class="form-control" id="social_instagram" name="social_instagram" value="<?= esc($settings['social_instagram']['value_en'] ?? '') ?>" placeholder="https://instagram.com/yourhandle">
                        </div>
                        <div class="col-md-6">
                            <label for="social_linkedin" class="form-label">
                                <i class="bi bi-linkedin text-primary me-1"></i> LinkedIn
                            </label>
                            <input type="url" class="form-control" id="social_linkedin" name="social_linkedin" value="<?= esc($settings['social_linkedin']['value_en'] ?? '') ?>" placeholder="https://linkedin.com/company/yourcompany">
                        </div>
                        <div class="col-md-6">
                            <label for="social_youtube" class="form-label">
                                <i class="bi bi-youtube text-danger me-1"></i> YouTube
                            </label>
                            <input type="url" class="form-control" id="social_youtube" name="social_youtube" value="<?= esc($settings['social_youtube']['value_en'] ?? '') ?>" placeholder="https://youtube.com/c/yourchannel">
                        </div>
                        <div class="col-md-6">
                            <label for="social_whatsapp" class="form-label">
                                <i class="bi bi-whatsapp text-success me-1"></i> WhatsApp
                            </label>
                            <input type="text" class="form-control" id="social_whatsapp" name="social_whatsapp" value="<?= esc($settings['social_whatsapp']['value_en'] ?? '') ?>" placeholder="+1234567890">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Save Button -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-body">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-lg me-1"></i> Save Settings
                    </button>
                </div>
            </div>

            <!-- SEO Settings -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-search me-2"></i>SEO Settings
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="meta_title_en" class="form-label">Default Meta Title (EN)</label>
                        <input type="text" class="form-control" id="meta_title_en" name="meta_title_en" value="<?= esc($settings['meta_title']['value_en'] ?? '') ?>">
                    </div>
                    <div class="mb-3">
                        <label for="meta_title_ar" class="form-label">Default Meta Title (AR)</label>
                        <input type="text" class="form-control" id="meta_title_ar" name="meta_title_ar" value="<?= esc($settings['meta_title']['value_ar'] ?? '') ?>" dir="rtl">
                    </div>
                    <div class="mb-3">
                        <label for="meta_description_en" class="form-label">Meta Description (EN)</label>
                        <textarea class="form-control" id="meta_description_en" name="meta_description_en" rows="2"><?= esc($settings['meta_description']['value_en'] ?? '') ?></textarea>
                    </div>
                    <div class="mb-0">
                        <label for="meta_description_ar" class="form-label">Meta Description (AR)</label>
                        <textarea class="form-control" id="meta_description_ar" name="meta_description_ar" rows="2" dir="rtl"><?= esc($settings['meta_description']['value_ar'] ?? '') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Analytics -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0 fw-semibold">
                        <i class="bi bi-graph-up me-2"></i>Analytics
                    </h5>
                </div>
                <div class="card-body">
                    <div class="mb-0">
                        <label for="google_analytics" class="form-label">Google Analytics ID</label>
                        <input type="text" class="form-control" id="google_analytics" name="google_analytics" value="<?= esc($settings['google_analytics']['value_en'] ?? '') ?>" placeholder="G-XXXXXXXXXX">
                        <small class="text-muted">Enter your GA4 Measurement ID</small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
