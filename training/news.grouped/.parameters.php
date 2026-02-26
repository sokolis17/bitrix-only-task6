<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

// Проверяем, подключен ли модуль, чтобы получить список типов
if (!\Bitrix\Main\Loader::includeModule("iblock")) {
    return;
}

$arComponentParameters = [
    "GROUPS" => [],
    "PARAMETERS" => [
        "IBLOCK_TYPE" => [
            "PARENT" => "BASE",
            "NAME" => "Тип инфоблока",
            "TYPE" => "STRING",
            "DEFAULT" => "news",
        ],
        "IBLOCK_ID" => [
            "PARENT" => "BASE",
            "NAME" => "ID инфоблока (если пусто - берутся все)",
            "TYPE" => "STRING",
            "DEFAULT" => "",
        ],
        "FILTER_NAME" => [
            "PARENT" => "DATA_SOURCE",
            "NAME" => "Имя переменной фильтра",
            "TYPE" => "STRING",
            "DEFAULT" => "",
        ],
        "SORT_BY1" => [
            "PARENT" => "DATA_SOURCE",
            "NAME" => "Поле сортировки",
            "TYPE" => "STRING",
            "DEFAULT" => "ACTIVE_FROM",
        ],
        "SORT_ORDER1" => [
            "PARENT" => "DATA_SOURCE",
            "NAME" => "Направление сортировки",
            "TYPE" => "STRING",
            "DEFAULT" => "DESC",
        ],
        "CACHE_TIME"  =>  ["DEFAULT"=>36000000],
    ],
];