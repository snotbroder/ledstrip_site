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

<!-- the row is a button that opens the modal -->
<button type="button" data-modal="user_modal_<?php _($user["user_pk"]); ?>" class="grid grid-cols-[2fr_2fr_1fr_1.5fr_7rem] gap-8 items-center w-full text-left bg-(--light-eggshell) px-4 py-6 border-t border-t-(--darkened-eggshell) last-of-type:rounded-b-lg group hover:bg-(--pure-eggshell) cursor-pointer <?php _($is_deleted ? "opacity-50" : ""); ?>">
    <div class="flex flex-col gap-1 ">
        <div class="flex gap-2 items-center">
            <img class="w-8" src="<?php _($user["user_avatar_path"]); ?>" alt="Brugeravatar">
            <p class="font-medium group-hover:text-(--darkened-sea)"><?php _($user["company_person_name"]); ?></p>
        </div>
    </div>
    <div class="flex flex-col gap-2 ">
        <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea)"><?php _($user["company_name"]); ?></p>
        <p class="text-(--light-blackbean) group-hover:text-(--pure-sea)">CVR: <?php _($user["company_cvr"]); ?></p>
    </div>
    <div>
        <p class="relative w-fit text-(--pure-blackbean) group-hover:text-(--darkened-sea)">
            <?php _($user_authority_string); ?>
            <?php if ($is_pending) { ?>
                <span class="absolute w-1.5 h-1.5 rounded-2xl top-0.5 -right-2.5 bg-(--system-warning)"></span>
            <?php } ?>
        </p>
    </div>
    <div class="flex flex-col gap-2">
        <p class="text-(--pure-blackbean) group-hover:text-(--darkened-sea)">Oprettet <?php _timeago($user["user_created_at"]); ?></p>
        <?php if ($user["user_verified_at"] == 0) { ?>
            <p class="text-(--light-blackbean) group-hover:text-(--pure-sea)">Ikke bekræftet</p>
        <?php } else { ?>
            <p class="text-(--light-blackbean) group-hover:text-(--pure-sea)">Bekræftet <?php _timeago($user["user_verified_at"]); ?></p>
        <?php } ?>
    </div>
    <?php if ($is_deleted) { ?>
        <p class="w-fit small justify-self-end tag-inactive">Inaktiv</p>
    <?php } elseif ($user["user_authority"] == 0) { ?>
        <p class="w-fit small justify-self-end tag-warning">Afventer</p>
    <?php } else { ?>
        <p class="w-fit small justify-self-end tag-active">Aktiv</p>
    <?php } ?>
</button>

<dialog id="user_modal_<?php _($user["user_pk"]); ?>" class="modal">
    <div class="flex gap-3 items-center">
        <img class="w-12" src="<?php _($user["user_avatar_path"]); ?>" alt="Brugeravatar">
        <div>
            <h5><?php _($user["company_person_name"]); ?></h5>
            <p class="small text-(--pure-blackbean)"><?php _($user_authority_string); ?></p>
        </div>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Kontakt</p>
        <p><?php _($user["user_email"]); ?></p>
        <p>+<?php _($user["company_person_phone_prefix"]); ?> <?php _($user["company_person_phone"]); ?></p>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Virksomhed</p>
        <p><?php _($user["company_name"]); ?></p>
        <p>CVR: <?php _($user["company_cvr"]); ?></p>
        <p><?php _($user["company_address"]); ?>, <?php _($user["company_postal"]); ?> <?php _($user["company_city"]); ?></p>
    </div>

    <div class="flex flex-col gap-1">
        <p class="small font-medium text-(--light-blackbean)">Aktivitet</p>
        <p>Oprettet <?php _(date("d/m/Y, H:i", (int) $user["user_created_at"])); ?></p>
        <?php if ($user["user_verified_at"] == 0) { ?>
            <p>Ikke bekræftet</p>
        <?php } else { ?>
            <p>Bekræftet sidst <?php _(date("d/m/Y, H:i", (int) $user["user_verified_at"])); ?></p>
        <?php } ?>
        <?php if ($is_deleted) { ?>
            <p class="font-medium text-(--system-danger)!">Slettet <?php _(date("d/m/Y, H:i", (int) $user["user_deleted_at"])); ?></p>
        <?php } ?>
    </div>

    <div class="flex gap-4 justify-end">
        <button type="button" data-close-modal class="cta-secondary">Luk</button>
        <?php if (_is_admin() && !$is_deleted) { ?>
            <!-- opens the confirm modal -->
            <button type="button" data-modal="delete_modal_<?php _($user["user_pk"]); ?>" class="cta-danger">Slet bruger</button>
        <?php } ?>
        <?php if ($is_pending) { ?>
            <button type="button" class="cta-primary" mix-post="/api/approve-user/<?php _($user["user_pk"]); ?>">Godkend bruger</button>
        <?php } ?>
    </div>
</dialog>

<?php if (_is_admin() && !$is_deleted) { ?>
    <dialog id="delete_modal_<?php _($user["user_pk"]); ?>" class="modal">
        <h5>Slet bruger?</h5>
        <p>Er du sikker på, at du vil slette <?php _($user["company_person_name"]); ?>? Brugeren kan ikke længere logge ind og får besked på e-mail.</p>
        <div class="flex gap-4 justify-end">
            <button type="button" data-close-modal class="cta-secondary">Annuller</button>
            <button type="button" class="cta-danger" mix-delete="/api/delete-user/<?php _($user["user_pk"]); ?>">Ja, slet bruger</button>
        </div>
    </dialog>
<?php } ?>