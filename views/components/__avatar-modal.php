<?php

/** @var array $account */
?>

<dialog id="avatar-modal" class="modal" onclick="if (event.target === this) this.close()">
    <h5>Vælg avatar</h5>
    <div id="avatar-toast"></div>
    <form mix-post="/api/update-avatar" class="flex flex-col gap-6">
        <div class="flex flex-wrap gap-3">
            <?php foreach (_get_avatars() as $i => $avatar) {
                $is_current = $avatar === $account["user_avatar_path"];
            ?>
                <!-- Got help from Claude -->
                <label class="relative p-1 border-4 rounded-full cursor-pointer has-checked:border-(--pure-sea) has-focus-visible:outline-2 <?php echo $is_current ? "border-(--light-blackbean)" : "border-transparent" ?>">
                    <input class="sr-only" type="radio" name="user_avatar_path" value="<?php _($avatar) ?>" <?php if ($is_current) echo "checked" ?>>
                    <img class="w-12 h-12" src="<?php _($avatar) ?>" alt="Avatar <?php _($i + 1) ?>">
                </label>
            <?php } ?>
        </div>
        <div class="flex gap-4 justify-end">
            <button type="button" class="cta-secondary" onclick="this.closest('dialog').close()">Annuller</button>
            <button class="cta-primary" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Gem">Gem</button>
        </div>
    </form>
</dialog>
