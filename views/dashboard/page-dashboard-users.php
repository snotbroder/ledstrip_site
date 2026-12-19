<?php
require_once ROOT . "/config/_.php";
_require_employee();
$title = "Dashboard";
$active = "brugere";
require_once ROOT . "/views/dashboard/dashboard_components/_header.php";

require_once ROOT . "/controllers/dashboard/api-get-users.php";
?>

<section class="flex flex-col gap-6">
    <div class="flex flex-col gap-2">
        <h1 class="font-sora text-(--darkened-blackbean) font-medium">Brugere</h1>
        <?php if ($pending_count > 0) { ?>
            <p class="small tag-warning"><?php _($pending_count == 1 ? "1 bruger afventer godkendelse" : "$pending_count brugere afventer godkendelse"); ?></p>
        <?php } ?>
    </div>
    <section class="border border-(--darkened-eggshell) rounded-lg">
        <div class="grid grid-cols-[2fr_2fr_1fr_1.5fr_7rem_2.75rem] gap-8 bg-(--pure-eggshell) p-4 rounded-t-lg">
            <p class="text-(--darkened-blackbean) font-medium">Fuldt navn</p>
            <p class="text-(--darkened-blackbean) font-medium">Virksomhed</p>
            <p class="text-(--darkened-blackbean) font-medium">Niveau</p>
            <p class="text-(--darkened-blackbean) font-medium">Aktivitet</p>
            <p class="text-(--darkened-blackbean) font-medium text-right">Status</p>
        </div>

        <section id="users_table" class="flex flex-col ">
            <?php if ($users) {
                foreach ($users as $user) {

                    require ROOT . '/views/dashboard/dashboard_components/__user-card.php';
                }
            } else {
            ?> <p>Ingen brugere i systemet</p>
            <?php
            } ?>
        </section>
    </section>

</section>

<script>
    // open the modal from the pencil button
    document.querySelectorAll("[data-modal]").forEach((row) => {
        row.addEventListener("click", () => document.getElementById(row.dataset.modal).showModal());
    });

    // close button
    document.querySelectorAll("[data-close-modal]").forEach((button) => {
        button.addEventListener("click", () => button.closest("dialog").close());
    });

    // close when clicking outside the modal
    document.querySelectorAll("dialog.modal").forEach((modal) => {
        modal.addEventListener("click", (e) => {
            if (e.target === modal) modal.close();
        });
    });
</script>