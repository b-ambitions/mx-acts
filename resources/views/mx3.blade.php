{{--
    MX-3 Act Template

    @package   b-ambitions/mx-acts
    @author    Mikhail Solovian <mikhail.s1990@gmail.com>
    @copyright 2026 Mikhail Solovian
    @license   MIT
--}}
        <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Акт МХ-3 № {{ $data->number }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10pt; line-height: 1.4; padding: 15px; }
        .header { text-align: right; font-size: 8pt; margin-bottom: 15px; }
        .codes-table { float: right; border-collapse: collapse; font-size: 8pt; }
        .codes-table td, .codes-table th { border: 1px solid #000; padding: 2px 6px; text-align: center; }
        .clear { clear: both; }
        .org-block { margin-bottom: 10px; }
        .org-block table { width: 100%; }
        .org-block td { padding: 2px 4px; vertical-align: top; }
        .org-block .label { width: 180px; }
        .org-block .value { border-bottom: 1px solid #000; }
        .title { text-align: center; margin: 15px 0; }
        .title h1 { font-size: 13pt; font-weight: bold; margin-bottom: 3px; }
        .title h2 { font-size: 10pt; font-weight: bold; margin-bottom: 3px; }
        .info-line { margin: 8px 0; }
        .reference { margin: 10px 0; font-style: italic; }
        .items-table { width: 100%; border-collapse: collapse; margin: 10px 0; font-size: 8pt; }
        .items-table th, .items-table td { border: 1px solid #000; padding: 4px; text-align: center; vertical-align: middle; }
        .items-table th { background-color: #f0f0f0; font-weight: bold; }
        .items-table .left { text-align: left; }
        .items-table .right { text-align: right; }
        .items-table tfoot td { font-weight: bold; background-color: #f9f9f9; }
        .total-text { margin: 8px 0; font-style: italic; }
        .notes { margin: 10px 0; }
        .signatures { margin-top: 25px; }
        .signatures table { width: 100%; }
        .signatures td { padding: 8px 4px; vertical-align: bottom; }
        .sign-line { border-bottom: 1px solid #000; min-width: 120px; display: inline-block; text-align: center; }
        .sign-hint { font-size: 7pt; text-align: center; color: #666; }
        .stamp { margin-top: 15px; font-size: 9pt; }
    </style>
</head>
<body>
<div class="header">
    <table class="codes-table">
        <tr><th colspan="2">Коды</th></tr>
        <tr><td>Форма по ОКУД</td><td>{{ $type->okud() }}</td></tr>
        <tr><td>по ОКПО</td><td>{{ $data->keeper->okpo ?? '' }}</td></tr>
    </table>
    <div class="clear"></div>
    <div>Унифицированная форма № МХ-3</div>
    <div>Утверждена постановлением Госкомстата России от 09.08.99 № 66</div>
</div>

<div class="org-block">
    <table>
        <tr><td class="label">Организация-хранитель:</td><td class="value">{{ $data->keeper->name }}</td></tr>
        <tr><td class="label">ИНН/КПП:</td><td class="value">{{ $data->keeper->innKpp() }}</td></tr>
    </table>
</div>

<div class="org-block">
    <table>
        <tr><td class="label">Организация-поклажедатель:</td><td class="value">{{ $data->depositor->name }}</td></tr>
        <tr><td class="label">ИНН/КПП:</td><td class="value">{{ $data->depositor->innKpp() }}</td></tr>
    </table>
</div>

<div class="title">
    <h1>АКТ № {{ $data->number }}</h1>
    <h2>О ВОЗВРАТЕ ТОВАРНО-МАТЕРИАЛЬНЫХ ЦЕННОСТЕЙ, СДАННЫХ НА ХРАНЕНИЕ</h2>
    <div>от {{ $data->returnDate ? $data->returnDate->format(config('mx-acts.date_format', 'd.m.Y')) : $data->formattedDate() }}</div>
</div>

<div class="reference">
    К акту о приеме-передаче товарно-материальных ценностей на хранение № {{ $data->number }} от {{ $data->formattedDate() }}
</div>

@if($data->contractNumber)
    <div class="info-line">
        Договор хранения № {{ $data->contractNumber }}
        @if($data->contractDate) от {{ $data->contractDate->format(config('mx-acts.date_format', 'd.m.Y')) }} @endif
    </div>
@endif

<table class="items-table">
    <thead>
    <tr>
        <th rowspan="2" style="width:25px;">№</th>
        <th rowspan="2" style="width:150px;">Наименование ТМЦ</th>
        <th rowspan="2" style="width:100px;">Характеристика</th>
        <th rowspan="2" style="width:45px;">Ед.</th>
        <th colspan="2">Количество</th>
        <th rowspan="2" style="width:65px;">Цена, руб.</th>
        <th rowspan="2" style="width:75px;">Сумма, руб.</th>
        <th rowspan="2" style="width:70px;">Примечание</th>
    </tr>
    <tr>
        <th style="width:60px;">Принято</th>
        <th style="width:60px;">Возвращено</th>
    </tr>
    </thead>
    <tbody>
    @foreach($data->items as $index => $item)
        <tr>
            <td>{{ $index + 1 }}</td>
            <td class="left">{{ $item->name }}</td>
            <td class="left">{{ $item->characteristics ?? '' }}</td>
            <td>{{ $item->unit }}</td>
            <td class="right">{{ number_format($item->quantity, 2, ',', ' ') }}</td>
            <td class="right">{{ number_format($item->returnedQuantity ?? $item->quantity, 2, ',', ' ') }}</td>
            <td class="right">{{ number_format($item->price, 2, ',', ' ') }}</td>
            <td class="right">{{ number_format($item->returnedAmount(), 2, ',', ' ') }}</td>
            <td></td>
        </tr>
    @endforeach
    </tbody>
    <tfoot>
    <tr>
        <td colspan="4">ИТОГО:</td>
        <td class="right">{{ number_format($data->totalQuantity(), 2, ',', ' ') }}</td>
        <td class="right">{{ number_format($data->totalReturnedQuantity(), 2, ',', ' ') }}</td>
        <td></td>
        <td class="right">{{ number_format($data->totalReturnedAmount(), 2, ',', ' ') }}</td>
        <td></td>
    </tr>
    </tfoot>
</table>

<div class="total-text">
    Всего возвращено наименований {{ $data->items->count() }}, на сумму {{ number_format($data->totalReturnedAmount(), 2, ',', ' ') }} руб.
</div>

@if($data->notes)
    <div class="notes"><strong>Примечание:</strong> {{ $data->notes }}</div>
@endif

<div class="signatures">
    <table>
        <tr>
            <td style="width:12%;">Возвратил:</td>
            <td style="width:22%;"><span class="sign-line">{{ $data->returnedBy ?? '' }}</span><br><span class="sign-hint">(должность)</span></td>
            <td style="width:18%;"><span class="sign-line"></span><br><span class="sign-hint">(подпись)</span></td>
            <td style="width:22%;"><span class="sign-line"></span><br><span class="sign-hint">(расшифровка)</span></td>
        </tr>
        <tr>
            <td>Принял:</td>
            <td><span class="sign-line">{{ $data->receivedBy ?? '' }}</span><br><span class="sign-hint">(должность)</span></td>
            <td><span class="sign-line"></span><br><span class="sign-hint">(подпись)</span></td>
            <td><span class="sign-line"></span><br><span class="sign-hint">(расшифровка)</span></td>
        </tr>
    </table>
</div>

<div class="stamp">М.П. хранителя</div>
</body>
</html>