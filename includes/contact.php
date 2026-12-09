<?php
$contactErrors = $contactErrors ?? [];
$contactOld    = $contactOld ?? ['name' => '', 'email' => '', 'message' => ''];
$esc = static fn (string $v): string => htmlspecialchars($v, ENT_QUOTES, 'UTF-8');
?>
<section class="section section-soft" id="contact">
    <div class="container contact-grid">
        <div class="contact-intro">
            <span class="eyebrow">Contact</span>
            <h2>Talk to the QuickPOS team</h2>
            <p>Questions about plans or a demo? Send us a message and we will reply within one business day.</p>
            <ul class="contact-points">
                <li>Free setup help</li>
                <li>Live product demo</li>
                <li>Migration from your current POS</li>
            </ul>
        </div>

        <form class="contact-form" method="post" action="index.php#contact" novalidate>
            <?php if ($contactErrors): ?>
                <div class="form-alert" role="alert">
                    <strong>Please fix the following:</strong>
                    <ul>
                        <?php foreach ($contactErrors as $error): ?>
                            <li><?= $esc($error) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <div class="field<?= isset($contactErrors['name']) ? ' has-error' : '' ?>">
                <label for="name">Name</label>
                <input type="text" id="name" name="name" autocomplete="name" value="<?= $esc($contactOld['name']) ?>" required>
            </div>

            <div class="field<?= isset($contactErrors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" autocomplete="email" value="<?= $esc($contactOld['email']) ?>" required>
            </div>

            <div class="field<?= isset($contactErrors['message']) ? ' has-error' : '' ?>">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5" required><?= $esc($contactOld['message']) ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Send message</button>
        </form>
    </div>
</section>
