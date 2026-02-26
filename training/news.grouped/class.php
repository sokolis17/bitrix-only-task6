<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use \Bitrix\Main\Loader;

class NewsGroupedComponent extends \CBitrixComponent
{
    //Подготовка параметров компонента

    public function onPrepareComponentParams($arParams)
    {
        $arParams["IBLOCK_TYPE"] = trim($arParams["IBLOCK_TYPE"]);
        $arParams["IBLOCK_ID"] = intval($arParams["IBLOCK_ID"]);

        if (!isset($arParams["CACHE_TIME"])) {
            $arParams["CACHE_TIME"] = 36000000;
        }

        return $arParams;
    }

    //Проверка подключения модулей

    protected function checkModules()
    {
        if (!Loader::includeModule("iblock")) {
            $this->showError("Модуль Инфоблоков не установлен");
            return false;
        }
        return true;
    }

    //Валидация входных параметров
    protected function checkParams()
    {
        if (empty($this->arParams["IBLOCK_TYPE"])) {
            $this->showError("Не указан Тип инфоблока");
            return false;
        }
        return true;
    }

    // Получение ID инфоблоков
    protected function getTargetIblockIds()
    {
        // Если ID передан явно - возвращаем только его 
        if ($this->arParams["IBLOCK_ID"] > 0) {
            return [$this->arParams["IBLOCK_ID"]];
        }

        // Если ID нет, ищем все активные инфоблоки заданного типа 
        $ids = [];
        $rsIblocks = \CIBlock::GetList(
            ['SORT' => 'ASC'],
            [
                'TYPE' => $this->arParams["IBLOCK_TYPE"],
                'ACTIVE' => 'Y',
                'SITE_ID' => SITE_ID
            ]
        );

        while ($arIblock = $rsIblocks->Fetch()) {
            $ids[] = $arIblock['ID'];
        }

        return $ids;
    }

    // Получение элементов
    protected function getElements($iblockIds)
    {
        if (empty($iblockIds)) {
            return [];
        }

        // Подготовка фильтра
        $arFilter = [
            "IBLOCK_ID" => $iblockIds,
            "IBLOCK_TYPE" => $this->arParams["IBLOCK_TYPE"],
            "ACTIVE" => "Y",
            "ACTIVE_DATE" => "Y",
            "CHECK_PERMISSIONS" => "Y",
        ];

        // Дополнительная фильтрация 
        if (!empty($this->arParams["FILTER_NAME"])) {
            global ${$this->arParams["FILTER_NAME"]};
            $arrFilter = ${$this->arParams["FILTER_NAME"]};
            if (is_array($arrFilter)) {
                $arFilter = array_merge($arFilter, $arrFilter);
            }
        }

        // Сортировка
        $arSort = [
            $this->arParams["SORT_BY1"] => $this->arParams["SORT_ORDER1"],
            "ID" => "DESC",
        ];

        // Выборка
        $arSelect = [
            "ID",
            "NAME",
            "IBLOCK_ID",
            "IBLOCK_NAME",
            "PREVIEW_TEXT",
            "PREVIEW_PICTURE",
            "DETAIL_PAGE_URL",
            "DATE_ACTIVE_FROM"
        ];

        $rsElements = \CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);

        $items = [];
        while ($ob = $rsElements->GetNextElement()) {
            $arFields = $ob->GetFields();
            $items[] = $arFields;
        }

        return $items;
    }

    //Группировка элементов
    protected function groupItems($items)
    {
        $groupedResult = [];
        foreach ($items as $item) {
            $iblockId = $item["IBLOCK_ID"];

            // Создаем структуру раздела, если её нет
            if (!isset($groupedResult[$iblockId])) {
                $groupedResult[$iblockId] = [
                    "IBLOCK_ID" => $iblockId,
                    "IBLOCK_NAME" => $item["IBLOCK_NAME"],
                    "ITEMS" => []
                ];
            }

            // Добавляем элемент
            $groupedResult[$iblockId]["ITEMS"][] = $item;
        }

        return $groupedResult;
    }
    //Вывод ошибки
    protected function showError($message)
    {
        ShowError($message);
    }

    public function executeComponent()
    {
        // 1. Проверки
        if (!$this->checkModules()) return;
        if (!$this->checkParams()) return;

        // 2. Кэширование
        if ($this->startResultCache()) {

            // 3. Получаем список ID инфоблоков
            $iblockIds = $this->getTargetIblockIds();

            if (empty($iblockIds)) {
                $this->abortResultCache();
                return;
            }

            // 4. Получаем элементы
            $items = $this->getElements($iblockIds);

            // 5. Группируем 
            // По заданию: $arResult['ITEMS'] должен быть сгруппирован по ID инфоблоков
            $this->arResult["ITEMS"] = $this->groupItems($items);

            // 6. Подключаем шаблон
            $this->includeComponentTemplate();
        }
    }
}
