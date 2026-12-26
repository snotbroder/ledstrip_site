<?php

/** @var array $user */

// show user_authority as text
// 0 = not approved, 1 = kunde, 2 = medarbejder, 3 = admin
// deleted users always show Slettet
$is_deleted = $user["user_deleted_at"] != 0;
if ($is_deleted) {
    $user_authority_string = "Slettet";
} elseif ($user["user_authority"] == 3) {
    $user_authority_string = "Admin";
} elseif ($user["user_authority"] == 2) {
    $user_authority_string = "Medarbejder";
} elseif ($user["user_authority"] == 1) {
    $user_authority_string = "Kunde";
} else {
    $user_authority_string = "Ikke godkendt";
}

// users that can be approved
$is_pending = $user["user_authority"] == 0 && !$is_deleted;
?>

<article class="grid grid-cols-[2fr_2fr_1fr_1.5fr_7rem_2.75rem] gap-8 items-center bg-(--light-eggshell) px-4 py-6 border-t border-t-(--darkened-eggshell) last-of-type:rounded-b-lg group hover:bg-(--pure-eggshell) <?php _esc($is_deleted ? "opacity-50" : ""); ?>">
    <div class="flex flex-col gap-1 ">
        <div class="flex gap-2 items-center">
            <img class="w-8" src="<?php _esc($user["user_avatar_path"]); ?>" alt="Brugeravatar">
            <p class="font-medium group-hover:text-(--darkened-sea)"><?php _esc($user["user_name"]); ?></p>
        </div>
    </div>
    <div class="flex flex-col gap-2 ">
        <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea) small"><?php _esc($user["company_name"]); ?></p>
        <p class="text-(--light-blackbean) group-hover:text-(--pure-sea)">CVR: <?php _esc($user["company_cvr"]); ?></p>
    </div>
    <div>
        <p class="relative w-fit text-(--pure-blackbean) group-hover:text-(--darkened-sea)">
            <?php _esc($user_authority_string); ?>
            <?php if ($is_pending) { ?>
                <span class="absolute w-1.5 h-1.5 rounded-2xl top-0.5 -right-2.5 bg-(--system-warning)"></span>
            <?php } ?>
        </p>
    </div>
    <div class="flex flex-col gap-2">
        <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea) ">Oprettet <?php _timeago($user["user_created_at"]); ?></p>
        <?php if ($user["user_verified_at"] == 0) { ?>
            <p class="text-(--light-blackbean) group-hover:text-(--pure-sea) small">E-mail ikke bekræftet</p>
        <?php } else { ?>
            <p class="text-(--light-blackbean) group-hover:text-(--pure-sea) small">E-mail bekræftet <?php _timeago($user["user_verified_at"]); ?></p>
        <?php } ?>
    </div>
    <?php if ($is_deleted) { ?>
        <p class="small justify-self-end tag-inactive">Inaktiv</p>
    <?php } elseif ($user["user_authority"] == 0) { ?>
        <p class="small justify-self-end tag-warning">Afventer</p>
    <?php } else { ?>
        <p class="small justify-self-end tag-active">Aktiv</p>
    <?php } ?>
    <button type="button" data-open-modal="#user_modal_<?php _esc($user["user_pk"]); ?>" class="cta-warning cta-icon group/edit" aria-label="Ret bruger">
        <img class="w-5 h-5 pointer-events-none group-hover/edit:hidden" src="/static/assets/icons/pencil-pure-eggshell.svg" alt="">
        <img class="w-5 h-5 pointer-events-none hidden group-hover/edit:block" src="/static/assets/icons/pencil-darkened-blackbean.svg" alt="">
    </button>
</article>

<dialog id="user_modal_<?php _esc($user["user_pk"]); ?>" class="modal">
    <div class="flex gap-3 items-center">
        <img class="w-12" src="<?php _esc($user["user_avatar_path"]); ?>" alt="Brugeravatar">
        <div>
            <h5><?php _esc($user["user_name"]); ?></h5>
            <p class="small text-(--pure-blackbean)"><?php _esc($user_authority_string); ?></p>
        </div>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Kontakt</p>
        <p><?php _esc($user["user_email"]); ?></p>
        <p>+<?php _esc($user["user_phone_prefix"]); ?> <?php _esc($user["user_phone"]); ?></p>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Virksomhed</p>
        <p><?php _esc($user["company_name"]); ?></p>
        <p>CVR: <?php _esc($user["company_cvr"]); ?></p>
        <p><?php _esc($user["company_address"]); ?>, <?php _esc($user["company_postal"]); ?> <?php _esc($user["company_city"]); ?></p>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Aktivitet</p>
        <p>Oprettet <?php _esc(date("d/m/Y, H:i", (int) $user["user_created_at"])); ?></p>
        <?php if ($user["user_verified_at"] == 0) { ?>
            <p>Ikke bekræftet</p>
        <?php } else { ?>
            <p>Bekræftet sidst <?php _esc(date("d/m/Y, H:i", (int) $user["user_verified_at"])); ?></p>
        <?php } ?>
        <?php if ($is_deleted) { ?>
            <p class="font-medium text-(--system-danger)!">Slettet <?php _esc(date("d/m/Y, H:i", (int) $user["user_deleted_at"])); ?></p>
        <?php } ?>
    </div>

    <?php if (_is_admin() && !$is_deleted && !$is_pending && $user["user_verified_at"] != 0 && $user["user_pk"] !== $_SESSION["user"]["user_pk"]) { ?>
        <form class="flex gap-2 items-end" mix-post="/api/update-user-authority/<?php _esc($user["user_pk"]); ?>">
            <div class="formgroup grow">
                <label for="user_authority_<?php _esc($user["user_pk"]); ?>">Niveau</label>
                <select required id="user_authority_<?php _esc($user["user_pk"]); ?>" name="user_authority">
                    <option value="0" <?php if ((int) $user["user_authority"] === 0) echo "selected"; ?>>Ikke godkendt</option>
                    <option value="1" <?php if ((int) $user["user_authority"] === 1) echo "selected"; ?>>Kunde</option>
                    <option value="2" <?php if ((int) $user["user_authority"] === 2) echo "selected"; ?>>Medarbejder</option>
                    <option value="3" <?php if ((int) $user["user_authority"] === 3) echo "selected"; ?>>Admin</option>
                </select>
            </div>
            <button class="cta-primary" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Gem niveau">Gem niveau</button>
        </form>
    <?php } ?>

    <div class="flex gap-4 justify-end">
        <button type="button" data-close-modal class="cta-secondary">Luk</button>
        <?php if (_is_admin() && !$is_deleted) { ?>
            <!-- opens the confirm modal -->
            <button type="button" data-open-modal="#delete_modal_<?php _esc($user["user_pk"]); ?>" class="cta-danger">Slet bruger</button>
        <?php } ?>
        <?php if (_is_admin() && $is_deleted) { ?>
            <button type="button" class="cta-primary" mix-post="/api/reinstate-user/<?php _esc($user["user_pk"]); ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Genaktiver bruger">Genaktiver bruger</button>
        <?php } ?>
        <?php if ($is_pending && $user["user_verified_at"] != 0) { ?>
            <button type="button" class="cta-primary" mix-post="/api/approve-user/<?php _esc($user["user_pk"]); ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Godkend bruger">Godkend bruger</button>
        <?php } ?>
    </div>
</dialog>

<?php if (_is_admin() && !$is_deleted) { ?>
    <dialog id="delete_modal_<?php _esc($user["user_pk"]); ?>" class="modal">
        <h5>Slet bruger?</h5>
        <p>Er du sikker på, at du vil slette <?php _esc($user["user_name"]); ?>? Brugeren kan ikke længere logge ind og får besked på e-mail.</p>
        <div class="flex gap-4 justify-end">
            <button type="button" data-close-modal class="cta-secondary">Annuller</button>
            <button type="button" class="cta-danger" mix-delete="/api/delete-user/<?php _esc($user["user_pk"]); ?>" mix-await='<img class="h-6 mx-auto" src="/static/assets/icons/loading-light.gif" alt="Indlæser">' mix-done="Ja, slet bruger">Ja, slet bruger</button>
        </div>
    </dialog>
<?php } ?>