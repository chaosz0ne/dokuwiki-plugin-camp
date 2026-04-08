<html>

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo $value('title') ?></title>
    <link rel="stylesheet" type="text/css" href="/lib/plugins/camp/assets/style.css?l=1" />
</head>

<body>
    <ul class="nav">
        <li class="nav-li-start"><a href="#start">
                <img src="/lib/plugins/camp/assets/icons/tend.png" />
            </a></li>
        <li class="nav-li-links">
            <a href="#links">
                <img src="/lib/plugins/camp/assets/icons/links.png" />
                <span><?php echo $value('menu_links') ?></span>
            </a>
        </li>
        <li class="nav-li-location">
            <a href="#location">
                <img src="/lib/plugins/camp/assets/icons/location.png" />
                <span><?php echo $value('menu_location') ?></span>
            </a>
        </li>
        <li class="nav-li-chaos">
            <a href="#chaoszone">
                <img src="/lib/plugins/camp/assets/icons/chaoszone.png" />
                <span><?php echo $value('menu_chaoszone') ?></span>
            </a>
        </li>
    </ul>

    <main>
        <section id="start">
            <div class="languages">
                <?php if ($value('lang_1_name')) { ?><a href="<?php echo $value('lang_1_link') ?>"><?php echo $value('lang_1_name') ?></a><?php } ?>
                <?php if ($value('lang_2_name')) { ?>| <a href="<?php echo $value('lang_2_link') ?>"><?php echo $value('lang_2_name') ?></a><?php } ?>
            <?php if ($value('lang_3_name')) { ?>| <a href="<?php echo $value('lang_3_link') ?>"><?php echo $value('lang_3_name') ?></a><?php } ?>
        <?php if ($value('lang_4_name')) { ?>| <a href="<?php echo $value('lang_4_link') ?>"><?php echo $value('lang_4_name') ?></a><?php } ?>
            </div>
            <div class="teaser">
                <div class="max-width">
                    <img src="<?php echo $value('image_src') ?>" alt="<?php echo $value('image_alt') ?>" />
                    <h1><?php echo $value('title') ?></h1>
                </div>
            </div>
            <div class="teaser-2">
                <?php echo $value('teaser') ?>
            </div>
            <div class="container max-width">
                <?php echo $value('intro') ?>
            </div>
        </section>
        <section id="links">
            <div class="container max-width pt-0">
                <h2><?php echo $value('links_headline') ?></h2>
                <ul class="links-list">
                    <li><a class="btn-primary" href="<?php echo $value('link_1_url') ?>" target="_blank"><?php echo $value('link_1_name') ?></a></li>
                    <?php for ($i = 2; $i < 9; $i++) {
                        if ($value("link_{$i}_url")) { ?>
                            <li><a href="<?php echo $value("link_{$i}_url") ?>" target="_blank"><?php echo $value("link_{$i}_name") ?></a></li>

                    <?php }
                    } ?>
                </ul>
            </div>
        </section>
        <section id="location">
            <div class="map-teaser"></div>
            <div class="container max-width">
                <h2><?php echo $value('location_line_1') ?></h2>
                <?php echo $value('location_line_2') ?><br />
                <?php echo $value('location_line_3') ?><br />
                <a target="_blank" href="<?php echo $value('location_link_1_url') ?>"><?php echo $value('location_link_1_name') ?></a><br />
                <?php if ($value('location_link_2_name')) { ?><a href="<?php echo $value('location_link_2_url') ?>" target="_blank" class="btn mt-4"><?php echo $value('location_link_2_name') ?></a> <?php } ?>
                <?php if ($value('location_link_3_name')) { ?><a href="<?php echo $value('location_link_3_url') ?>" target="_blank" class="btn mt-4"><?php echo $value('location_link_3_name') ?></a> <?php } ?>
            </div>
        </section>
        <section id="chaoszone">
            <div class="container max-width">
                <h2><?php echo $value('choaszone_headline') ?></h2>
                <div class="caoszone-row">
                    <div>
                        <?php echo $value('choaszoone_content') ?>
                    </div>
                    <div>
                        <img src="/lib/plugins/camp/assets/chaoszone.svg" />
                    </div>
                </div>

            </div>
        </section>
    </main>
    <footer>
        <a href="<?php echo $value('link_impressum_url') ?>" target="_blank"><?php echo $value('link_impressum_name') ?></a> <span>&#183;</span>
        <a href="<?php echo $value('link_dataprot_url') ?>" target="_blank"><?php echo $value('link_dataprot_name') ?></a> <span>&#183;</span>
        <a href="<?php echo  wl($ID, ['do' => 'admin', 'page' => 'camp']); ?>"><?php echo $value('link_admin_name') ?></a>
    </footer>
    <script src="/lib/plugins/camp/assets/script.js"></script>
</body>

</html>