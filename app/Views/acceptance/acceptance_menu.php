<?php echo view('acceptance/common/menu'); ?>
<body>
    <div class="container">
        <div aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?=base_url()?>/acceptance/abstract_list">My Activity</a></li>
                <li class="breadcrumb-item"><a href="javascript:location.reload()">Refresh</a></li>
            </ol>
        </div>

        <?=$presentation_data_view ?? ''?>
            <div class="card mt-2">
                <div class="card-header bg-primary text-white p-3">
                    Acceptance Menu
                </div>
                <div class="card-body">
                    <div class="col-md-12">
                        <div id="landing-page-contents" class="container-fluid p-4">
                            <div class="submission-menu" style="font-family: inherit;">
                                <?php $stepNumber = 1; ?>
                                <a id="speakerAcceptance" href="<?=base_url()?>/acceptance/speaker_acceptance/<?=$abstract_id?>" class="btn btn-white btn-sm round-0 text-start ps-0 fw-bold" style="width:80%; border-bottom:1px solid #0d6efd"><num class="btn-sm me-2 text-white " style="background-color:#0d6efd; padding:5px 10px 5px 10px"><?=$stepNumber ++ ?> </num> Speaker Acceptance
                                    <?=isset($author_acceptance) && (!empty($author_acceptance->acceptance_confirmation_date)|| $author_acceptance->acceptance_confirmation_date !== Null )? '<span class="float-end text-success"><i class="fw-bold  fas fa-check-circle"> </i> Completed </span>' :'<span class="float-end text-danger"><i class="fw-bold fas fa-exclamation-circle"></i> Incomplete </span>' ?>
                                </a>

                                <?php if($author_acceptance && $author_acceptance->acceptance_confirmation == 1): ?>
                                <a id="presentationUpload" href="<?=base_url()?>/acceptance/manuscript/<?=$abstract_id?>" class="btn btn-white btn-sm round-0 text-start ps-0 fw-bold" style="width:80%; border-bottom:1px solid #0d6efd"><num class="btn-sm me-2 text-white " style="background-color:#0d6efd; padding:5px 10px 5px 10px"><?=$stepNumber ++ ?> </num> Manuscript
                                    <?=isset($author_acceptance) && (!empty($author_acceptance->presentation_original_name)|| $author_acceptance->presentation_original_name !== '' )? '<span class="float-end text-success"><i class="fw-bold  fas fa-check-circle"> </i> Completed </span>' :'<span class="float-end text-danger"><i class="fw-bold fas fa-exclamation-circle"></i> Incomplete </span>' ?>
                                </a>
                                <?php endif ?>

                                <a id="impactStatement" href="<?=base_url()?>/acceptance/impact_statement/<?=$abstract_id?>" class="btn btn-white btn-sm round-0 text-start ps-0 fw-bold" style="width:80%; border-bottom:1px solid #0d6efd"><num class="btn-sm me-2 text-white " style="background-color:#0d6efd; padding:5px 10px 5px 10px"><?=$stepNumber ++ ?> </num> Impact Statement
                                    <?=isset($author_acceptance) && (!empty($author_acceptance->impact_statement !== '') )? '<span class="float-end text-success"><i class="fw-bold  fas fa-check-circle"> </i> Completed </span>' :'<span class="float-end text-danger"><i class="fw-bold fas fa-exclamation-circle"></i> Incomplete </span>' ?>
                                </a>

                                    <!--Hide finalize-->
<!--                                <a href="--><?php //=base_url()?><!--/acceptance/speaker_acceptance_finalize/--><?php //=$abstract_id?><!--" class="btn btn-white btn-sm round-0 text-start ps-0 fw-bold" style="width:80%; border-bottom:1px solid #0d6efd"><num class="btn-sm me-2 text-white " style="background-color:#0d6efd; padding:5px 10px 5px 10px">--><?php //=$stepNumber ++ ?><!-- </num> Print/Preview/Finalize-->
<!--                                    --><?php //=isset($author_acceptance) && (!empty($author_acceptance->is_finalized)|| $author_acceptance->is_finalized == 1 )? '<span class="float-end text-success"><i class="fw-bold  fas fa-check-circle"> </i> Completed </span>' :'<span class="float-end text-danger"><i class="fw-bold fas fa-exclamation-circle"></i> Incomplete </span>' ?>
<!--                                </a>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>
