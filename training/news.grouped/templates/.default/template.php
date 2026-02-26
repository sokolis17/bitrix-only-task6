<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arResult */
?>

<div class="grouped-news-list">
    <?php if (empty($arResult["ITEMS"])): ?>
        <p>Элементы не найдены.</p>
    <?php return; endif; ?>

    <?php foreach ($arResult["ITEMS"] as $iblockId => $arIblockGroup): ?>
        
        <!-- Заголовок группы (Инфоблока) -->
        <div class="news-group">
            <h3>Инфоблок: <?= $arIblockGroup["IBLOCK_NAME"] ?> (ID: <?= $iblockId ?>)</h3>
            
            <ul class="news-items">
                <?php foreach ($arIblockGroup["ITEMS"] as $arItem): ?>
                    <li>
                        <b><?= $arItem["NAME"] ?></b> 
                        <span>(<?= $arItem["DATE_ACTIVE_FROM"] ?>)</span>
                        <p><?= $arItem["PREVIEW_TEXT"] ?></p>
                        <a href="<?= $arItem["DETAIL_PAGE_URL"] ?>">Подробнее</a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
        <hr>

    <?php endforeach; ?>
</div>