<?php

/** @var string $message **/ ?>

<!-- .toast fades the toast out, mix-ttl removes it when the fade is done -->
<div mix-ttl="4000" class="toast rounded-sm bg-(--system-failure) p-6 my-4 text-(--pure-eggshell) shadow-md flex gap-4 items-center">
    <div class="w-8"><img src="/static/assets/icons/alert-circle-eggshell.svg" alt="Alert circle"></div>
    <?php if (isset($message)) : ?>
        <p class=" text-(--pure-eggsehll)"><?php _esc($message); ?></p>
    <?php else : ?>
        <p class="text-(--pure-eggsehll)">An unknown error occurred.</p>
    <?php endif; ?>
</div>