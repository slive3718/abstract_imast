<?php

use App\Models\DesignationsModel;

?>
<style>
    .nav-link {
        height: 120px;
        font-family: 'Calibri', Helvetica Neue, Helvetica, sans-serif;
        font-size: 17px;
        border-bottom-right-radius : 4px;
        border-bottom-left-radius : 4px;
    }
    .card > .nav-link {
        height: auto;
        min-height: 150px;
        font-family: 'Calibri', Helvetica Neue, Helvetica, sans-serif;
        font-size: 17px;
    }

    .nav-link.active{
        box-shadow: 0 .5rem 1rem rgba(0,0,0,.15) !important

    }

    .eventDiv {
        width: 100%;
        max-width: 900px;
    }

    .scheduleTabNav .eventDiv {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(7rem, 1fr));
        margin-inline: auto !important;
    }

    .scheduleTabNav .eventDiv > .col {
        min-width: 0;
        width: 100%;
    }

    .scheduleTabNav .nav-link {
        width: 100%;
        min-height: 44px;
        height: auto;
        white-space: normal;
        overflow-wrap: anywhere;
        padding: .75rem .5rem;
    }

    .scheduleTabNav .nav-link.active {
        background: #fff;
        border-color: transparent;
        color: #d45245 !important;
        box-shadow: 0 .25rem .75rem rgba(0, 0, 0, .25) !important;
    }

    .scheduleTabNav .nav-link.active .scheduleTab p:first-child {
        color: #d45245;
    }

    .tab-pane,
    .accordion,
    .accordion-body {
        min-width: 0;
    }

    .accordion-button {
        min-height: 44px;
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .card-header h4 {
        overflow-wrap: anywhere;
    }

    .scheduleContent {
        overflow-wrap: anywhere;
    }

    .scheduleTab p:first-child {
        color: #d45245;
    }

    .color-yellow{
        color: #d45245;
    }

    .scheduleTab p:first-child:active {
        color: white;
    }

    .scheduleTabNav .nav-link:active {
        color: white;
    }

    #main-banner {
        width: 100% !important;
        object-fit: cover;
        mix-blend-mode: multiply;
    }

    .card {
        margin-bottom: 20px;
    }

    .glass-container{
        background: rgba(255, 255, 255, 0.2);
        border-radius: 16px;
        box-shadow: 0 4px 30px rgba(0, 0, 0, 0.1);
        backdrop-filter: blur(5px);
        -webkit-backdrop-filter: blur(5px);
        border: 1px solid rgba(255, 255, 255, 0.3);
    }

    .text-primary{
        color: #0549a0 !important;
    }

    .bg-primary{
        background-color: #0549a0 !important;
        color: white
    }
    .bg-primary:after{
        color: white;
        border-radius: 3px;
        background-color: white;
    }

    @media (max-width: 767.98px) {
        .glass-container {
            max-width: 100%;
            padding: .5rem;
        }

        .scheduleTabNav {
            border-bottom: 0;
            margin-bottom: 1rem;
        }

        .scheduleTabNav .eventDiv {
            grid-template-columns: repeat(auto-fit, minmax(5.5rem, 1fr));
            gap: .5rem;
            --bs-gutter-x: 0;
            --bs-gutter-y: 0;
        }

        .scheduleTabNav .nav-link {
            height: 100%;
            min-height: 4.5rem;
            padding: .6rem .25rem;
            border: 1px solid #c9d7e8;
            border-radius: .5rem;
            background: #fff;
            line-height: 1.25;
        }

        .scheduleTabNav .nav-link:focus-visible {
            outline: 3px solid #d45245;
            outline-offset: 2px;
        }

        .scheduleTabNav .scheduleTab p {
            margin: 0;
        }

        .scheduleTabNav .scheduleTab p:first-child {
            color: #0549a0;
            font-size: .9rem;
        }

        .scheduleTabNav .scheduleTab p:last-child {
            margin-top: .25rem;
            font-size: .75rem;
            font-weight: 500 !important;
        }

        .scheduleContent .card > .nav-link {
            min-height: 0;
        }

        .scheduleContent .scheduleTab h3 {
            margin-top: .5rem !important;
        }

        .scheduleContent .scheduleTab h4 {
            font-size: 1.125rem;
        }

        .card-body > .row > .col-3,
        .card-body > .row > .col-9 {
            width: 100%;
        }

        .chairDiv {
            margin-bottom: 1rem;
        }

        .card-header h4 .float-end {
            display: block;
            float: none !important;
            margin-top: .25rem;
        }

        .scheduleContent table {
            table-layout: fixed;
        }

        .scheduleContent table td:first-child {
            width: 6rem !important;
            white-space: normal !important;
        }
    }

</style>

<div class="container-fluid px-0 mt-5">
    <div class="text-center mt-md-4">
        <img id="main-banner" src="<?= base_url('main_banner.png') ?>" class="figure-img" alt="Main Banner">
    </div>
    <hr style="color: #d45245; opacity: 1">
</div>

<main class="light-white">
    <div class="container shadow-lg glass-container">
        <nav>
            <div class="nav nav-tabs scheduleTabNav" id="nav-tab" role="tablist">
                <div class="row g-3 text-center m-auto eventDiv sha">
                    <?php if (!empty($schedules)): ?>
                        <?php foreach ($schedules as $schedule): ?>
                            <div class="col">
                                <button class="nav-link text-primary" type="button"
                                     id="nav-<?= htmlspecialchars($schedule['id'], ENT_QUOTES, 'UTF-8') ?>"
                                     data-bs-toggle="tab"
                                     data-bs-target="#tab-<?= htmlspecialchars($schedule['id'], ENT_QUOTES, 'UTF-8') ?>"
                                     role="tab"
                                     aria-selected="false"
                                     aria-controls="tab-<?= htmlspecialchars($schedule['id'], ENT_QUOTES, 'UTF-8') ?>">
                                    <div class="scheduleTab">
                                        <p class="fw-bolder h3"><?= date('l', strtotime($schedule['date'])) ?></p>
                                        <p class="fw-bolder"><?= htmlspecialchars($schedule['date'], ENT_QUOTES, 'UTF-8') ?></p>
                                    </div>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <div class="tab-content scheduleContent" id="nav-tabContent">
            <?php if (!empty($schedules)): ?>
                <?php foreach ($schedules as $schedule): ?>
                    <div class="tab-pane fade"
                         id="tab-<?= htmlspecialchars($schedule['id'], ENT_QUOTES, 'UTF-8') ?>"
                         role="tabpanel"
                         aria-labelledby="nav-<?= htmlspecialchars($schedule['id'], ENT_QUOTES, 'UTF-8') ?>">

                        <div class="card col mb-3 p-3 text-center shadow">
                            <div class="nav-link">
                                <div class="scheduleTab ">
                                    <h3 class="fw-bolder text-primary mt-4"><?= htmlspecialchars(date('l, M. d, Y', strtotime($schedule['date'])), ENT_QUOTES, 'UTF-8') ?></h3>
                                    <h4 class="fw-bolder">34th Scoliosis Research Society (SRS) <br>
                                        International Meeting on Advanced Spine Techniques (IMAST) <br>
                                        Copenhagen, Denmark,
                                        April 7-9, 2027</h4>
                                </div>
                            </div>
                        </div>

                        <?php if(!empty($schedule['events'] )): foreach ($schedule['events'] as $event): ?>
                            <div class="card text-start shadow">
                                <div class="card-header bg-none">  <hr style="height: 3px; border-width: 0; color: #d45245; background-color: #d45245; max-width: 130px; opacity:100%"/>
                                    <h4 class="fw-bolder text-primary"><?= htmlspecialchars(ucfirst($event['session_title']), ENT_QUOTES, 'UTF-8') ?> <span class="float-end fw-normal" style="font-size: 16px" ><?=$event['track']['name'] ?? ''?></span></h4>
                                    <h5 class="text-success">
                                        <?= htmlspecialchars(date('h:i a', strtotime($event['session_start_time'])), ENT_QUOTES, 'UTF-8') ?> -
                                        <?= htmlspecialchars(date('h:i a', strtotime($event['session_end_time'])), ENT_QUOTES, 'UTF-8') ?>  CEST |
                                        <?= htmlspecialchars($event['room_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </h5>
                                    <?php if(!empty($event['content_tag_name'])):?>
                                    <div class="fw-bolder text-success p-2 border-success border alert alert-success d-inline-block" style="font-size: 14px">
                                        <?= htmlspecialchars($event['content_tag_name'], ENT_QUOTES, 'UTF-8') ?>
                                    </div>
                                    <?php endif;?>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-12 col-md-3">
                                            <div class="chairDiv">

                                                <?php if (!empty($event['moderators'])): ?>
                                                    <h5 class="text-primary fw-bolder">Session Moderator(s):</h5>
                                                    <?php foreach ($event['moderators'] as $moderator): ?>
                                                        <?php
                                                        $moderatorDesignationText = '';
                                                        if (!empty($moderator['designation']) && is_array($moderator['designation'])) {
                                                            $moderatorDesignationText = implode(', ', array_filter($moderator['designation']));
                                                        }
                                                        ?>
                                                        <div>
                                                            <span class="fw-bolder"><?= htmlspecialchars($moderator['name'] . ' '. ($moderator['middle_name'] ? $moderator['middle_name'] . '. ' : '') . $moderator['surname'], ENT_QUOTES, 'UTF-8') ?><?= $moderatorDesignationText !== '' ? ', ' . htmlspecialchars($moderatorDesignationText, ENT_QUOTES, 'UTF-8') : '' ?>
                                                            </span>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                                <?php if (!empty($event['table_moderators'])): ?>
                                                    <h5 class="text-primary fw-bolder mt-3">Table Moderator(s):</h5>
                                                    <?php foreach ($event['table_moderators'] as $tableModerator): ?>
                                                        <?php
                                                        $tableModeratorDesignationText = '';
                                                        if (!empty($tableModerator['designation']) && is_array($tableModerator['designation'])) {
                                                            $tableModeratorDesignationText = implode(', ', array_filter($tableModerator['designation']));
                                                        }
                                                        ?>
                                                        <div>
                                                            <span class="fw-bolder"><?= htmlspecialchars($tableModerator['name'] . ' ' . (!empty($tableModerator['middle_name']) ? $tableModerator['middle_name'] . '. ' : '') . $tableModerator['surname'], ENT_QUOTES, 'UTF-8') ?><?= $tableModeratorDesignationText !== '' ? ', ' . htmlspecialchars($tableModeratorDesignationText, ENT_QUOTES, 'UTF-8') : '' ?></span>
                                                        </div>
                                                    <?php endforeach; ?>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="col-12 col-md-9">
                                            <div class="accordion border-0 talkCollapseItem" id="scheduleAccordion-<?=$event['id']?>" >
                                                <div class="accordion-item border-0">
                                                    <?php if (!empty($event['talks'])): ?>
                                                        <h2 class="accordion-header">
                                                            <button class="btn-outline-primary btn-sm accordion-button collapsed fw-bolder" type="button" data-bs-toggle="collapse" data-bs-target="#talkCollapse-<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" aria-expanded="false">
                                                                <span class="me-2 toggle-icon">+</span> View Full Session Schedule
                                                            </button>
                                                        </h2>
                                                    <?php endif ?>
                                                    <div id="talkCollapse-<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" class="accordion-collapse collapse">
                                                        <div class="accordion-body p-0">
                                                            <?php if (!empty($event['talks'])): ?>
                                                                <div class="table-responsive">
                                                                <table class="table table-bordered">
                                                                    <?php foreach ($event['talks'] as $talk): ?>
                                                                        <?php
                                                                        $isHeading = strip_tags($talk['item_type']) === 'heading';
                                                                        $hasAbstract = !empty($talk['abstract_id']);
                                                                        ?>

                                                                        <tr class="table-secondary">
                                                                            <?php if (!$isHeading): ?>
                                                                                <td class="text-nowrap" style="width: 80px; vertical-align: top;">
                                                                                    <?= htmlspecialchars(date('h:i a', strtotime($talk['time_start'])), ENT_QUOTES, 'UTF-8') ?>
                                                                                    -
                                                                                    <?= htmlspecialchars(date('h:i a', strtotime($talk['time_end'])), ENT_QUOTES, 'UTF-8') ?>
                                                                                </td>
                                                                                <td style="vertical-align: top;">
                                                                                    <span class="fw-bolder">
                                                                                        <?php if ($hasAbstract): ?>
                                                                                            <?= strip_tags($talk['title']) ?>
                                                                                        <?php else: ?>
                                                                                            <?= strip_tags($talk['custom_abstract_desc']) ?>
                                                                                        <?php endif; ?>
                                                                                    </span>
                                                                                </td>
                                                                            <?php else: ?>
                                                                                <td></td>
                                                                                <td class="fw-bolder text-primary">
                                                                                    <?= strip_tags($talk['item_title']) ?>
                                                                                </td>
                                                                            <?php endif; ?>
                                                                        </tr>
                                                                        <?php if (!empty($talk['presenters']) || !empty($talk['panelist'])): ?>
                                                                            <tr class="" style="background-color:white !important;">
                                                                                <td>
                                                                                    <p class="fw-bolder">
                                                                                        <!--                                                                                        --><?php //= $talk['submission_type'] === 'panel' ? 'Panelist(s)' : 'Presenter(s)' ?>
                                                                                    </p>
                                                                                </td>
                                                                                <td class="p-0">
                                                                                    <ul class="ps-0 list-group">
                                                                                        <?php if ($talk['submission_type'] === 'panel' && !empty($talk['panelist'])): ?>
                                                                                            <li class="list-group-item " style="list-style: none;">
                                                                                                <span class="fw-bolder"><?= htmlspecialchars($talk['paper_sub']['custom_id'], ENT_QUOTES, 'UTF-8') ?></span>
                                                                                                <?= $talk['paper_sub']['individual_panel_title']
                                                                                                        ? '<span class="fw-bolder">' . strip_tags($talk['paper_sub']['individual_panel_title']) . '</span><br>'
                                                                                                        : '' ?>
                                                                                                <?= trim($talk['panelist']['user_name'] . ' ' . $talk['panelist']['user_surname']) ?>
                                                                                                <?= !empty($talk['panelist']['deg']) ? ', ' . htmlspecialchars($talk['panelist']['deg'], ENT_QUOTES, 'UTF-8') : '' ?>
                                                                                                <?php if (!empty($event['talks'])): ?>
                                                                                                    <div class="accordion mt-2" id="accordionExample">
                                                                                                        <div class="accordion-item">

                                                                                                        </div>
                                                                                                    </div>
                                                                                                <?php endif; ?>
                                                                                            </li>
                                                                                        <?php elseif (!empty($talk['presenters'])): ?>
                                                                                            <?php foreach ($talk['presenters'] as $presenter): ?>
                                                                                                <!--                                                                                                       Designations-->
                                                                                                <?php
                                                                                                $presenterDesignationText = '';
                                                                                                if (!empty($presenter['details']['designation']) && is_array($presenter['details']['designation'])) {
                                                                                                    $presenterDesignationText = implode(', ', array_filter($presenter['details']['designation']));
                                                                                                }
                                                                                                ?>

                                                                                                <li class="list-group-item" style="list-style: none;">
                                                                                                    <?= trim($presenter['user_name'] . ' ' .$presenter['middle_name']. ' ' . $presenter['user_surname']). (!empty($presenterDesignationText) ? ', ' . htmlspecialchars($presenterDesignationText, ENT_QUOTES, 'UTF-8') : '') ?>
                                                                                                    <?php if (!empty($presenter['details'])): ?>
                                                                                                        <?php if (!empty($event['talks'])): ?>
                                                                                                            <div class="accordion mt-2" id="accordionExample">
                                                                                                                <div class="accordion-item">

                                                                                                                </div>
                                                                                                            </div>
                                                                                                        <?php endif; ?>
                                                                                                    <?php endif; ?>
                                                                                                </li>
                                                                                            <?php endforeach; ?>
                                                                                        <?php endif; ?>
                                                                                    </ul>
                                                                                </td>
                                                                            </tr>
                                                                        <?php endif; ?>
                                                                    <?php endforeach; ?>
                                                                </table>
                                                                </div>
                                                            <?php endif; ?>
                                                        </div>
                                                    </div>

                                                </div>

                                                <?php if($event['description']):?>
                                                    <div class="accordion-item border-0">
                                                        <h2 class="accordion-header">
                                                            <button class="btn-primary btn-sm accordion-button collapsed fw-bolder" type="button" data-bs-toggle="collapse" data-bs-target="#descriptionCollapse-<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" aria-expanded="false">
                                                                <span class="me-2 toggle-icon">+</span> Session Description
                                                            </button>
                                                        </h2>
                                                        <div id="descriptionCollapse-<?= htmlspecialchars($event['id'], ENT_QUOTES, 'UTF-8') ?>" class="accordion-collapse collapse">
                                                            <div class="accordion-body p-0">
                                                                <?= htmlspecialchars($event['description'], ENT_QUOTES, 'UTF-8') ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        document.querySelectorAll('.accordion-button').forEach(button => {
            button.addEventListener('click', function () {
                const icon = this.querySelector('.toggle-icon');
                icon.textContent = this.classList.contains('collapsed') ? "+" : "-";
            });
        });

        const firstTabLink = document.querySelector('.scheduleTabNav .nav-link');
        if (firstTabLink) {
            firstTabLink.classList.add('active');
            firstTabLink.setAttribute('aria-selected', 'true');
        }

        const firstTabPane = document.querySelector('.tab-content .tab-pane');
        if (firstTabPane) {
            firstTabPane.classList.add('show', 'active');
        }
    });
</script>
