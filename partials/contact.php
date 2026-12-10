<?php
/** @var array<string, string> $errors */
/** @var array{name: string, email: string, message: string} $old */
?>
<section class="section" id="contact">
    <div class="container contact-grid">
        <div class="contact-copy">
            <p class="eyebrow">Contact</p>
            <h2>Talk to the QuickPOS team</h2>
            <p>Questions about plans, hardware or moving from your current system? Send us a message and we'll get back to you within one business day.</p>
            <ul class="contact-points">
                <li>Free setup help for every plan</li>
                <li>Import your products from Excel</li>
                <li>Training for your staff</li>
            </ul>
        </div>

        <!-- novalidate: the browser lets every submission through, so the PHP server-side validation is what checks the input -->
        <form class="contact-form" action="contact.php" method="post" novalidate>
            <?php if ($errors !== []): ?>
                <div class="form-alert" role="alert">Please fix the highlighted fields and send again.</div>
            <?php endif; ?>

            <div class="field<?= isset($errors['name']) ? ' has-error' : '' ?>">
                <label for="name">Name</label>
                <input id="name" name="name" type="text" autocomplete="name" value="<?= e($old['name']) ?>"
                    <?= isset($errors['name']) ? 'aria-invalid="true" aria-describedby="name-error"' : '' ?>>
                <?php if (isset($errors['name'])): ?>
                    <p class="field-error" id="name-error"><?= e($errors['name']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['email']) ? ' has-error' : '' ?>">
                <label for="email">Email</label>
                <input id="email" name="email" type="email" autocomplete="email" value="<?= e($old['email']) ?>"
                    <?= isset($errors['email']) ? 'aria-invalid="true" aria-describedby="email-error"' : '' ?>>
                <?php if (isset($errors['email'])): ?>
                    <p class="field-error" id="email-error"><?= e($errors['email']) ?></p>
                <?php endif; ?>
            </div>

            <div class="field<?= isset($errors['message']) ? ' has-error' : '' ?>">
                <label for="message">Message</label>
                <textarea id="message" name="message" rows="5"
                    <?= isset($errors['message']) ? 'aria-invalid="true" aria-describedby="message-error"' : '' ?>><?= e($old['message']) ?></textarea>
                <?php if (isset($errors['message'])): ?>
                    <p class="field-error" id="message-error"><?= e($errors['message']) ?></p>
                <?php endif; ?>
            </div>

            <button class="btn btn-primary btn-block btn-lg" type="submit">Send message</button>
        </form>
    </div>
</section>
