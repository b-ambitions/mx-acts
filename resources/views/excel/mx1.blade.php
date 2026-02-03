<table>
    <tr><td colspan="10" style="text-align:right;font-size:9pt;">Унифицированная форма № МХ-1</td></tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="2"><strong>Организация-хранитель:</strong></td>
        <td colspan="8">{{ $data->keeper->name }}</td>
    </tr>
    <tr>
        <td colspan="2">ИНН/КПП:</td>
        <td colspan="8">{{ $data->keeper->innKpp() }}</td>
    </tr>
    <tr>
        <td colspan="2">Адрес:</td>
        <td colspan="8">{{ $data->keeper->address ?? '' }}</td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="2"><strong>Организация-поклажедатель:</strong></td>
        <td colspan="8">{{ $data->depositor->name }}</td>
    </tr>
    <tr>
        <td colspan="2">ИНН/КПП:</td>
        <td colspan="8">{{ $data->depositor->innKpp() }}</td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="10" style="text-align:center;font-weight:bold;font-size:14pt;">АКТ № {{ $data->number }}</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center;font-weight:bold;">О ПРИЕМЕ-ПЕРЕДАЧЕ ТОВАРНО-МАТЕРИАЛЬНЫХ ЦЕННОСТЕЙ НА ХРАНЕНИЕ</td>
    </tr>
    <tr>
        <td colspan="10" style="text-align:center;">от {{ $data->formattedDate() }}</td>
    </tr>
    @if($data->contractNumber)
        <tr>
            <td colspan="10">Договор хранения № {{ $data->contractNumber }} @if($data->contractDate) от {{ $data->contractDate->format('d.m.Y') }} @endif</td>
        </tr>
    @endif
    @if($data->storagePeriod())
        <tr>
            <td colspan="10">Срок хранения: {{ $data->storagePeriod() }}</td>
        </tr>
    @endif
    <tr><td colspan="10"></td></tr>
    <tr style="font-weight:bold;background-color:#e0e0e0;">
        <td style="border:1px solid #000;text-align:center;">№</td>
        <td style="border:1px solid #000;text-align:center;">Наименование ТМЦ</td>
        <td style="border:1px solid #000;text-align:center;">Характеристика</td>
        <td style="border:1px solid #000;text-align:center;">Код</td>
        <td style="border:1px solid #000;text-align:center;">Ед.изм.</td>
        <td style="border:1px solid #000;text-align:center;">Мест</td>
        <td style="border:1px solid #000;text-align:center;">Кол-во</td>
        <td style="border:1px solid #000;text-align:center;">Цена</td>
        <td style="border:1px solid #000;text-align:center;">Сумма</td>
        <td style="border:1px solid #000;text-align:center;">Вес</td>
    </tr>
    @foreach($data->items as $index => $item)
        <tr>
            <td style="border:1px solid #000;text-align:center;">{{ $index + 1 }}</td>
            <td style="border:1px solid #000;">{{ $item->name }}</td>
            <td style="border:1px solid #000;">{{ $item->characteristics ?? '' }}</td>
            <td style="border:1px solid #000;text-align:center;">{{ $item->code ?? '' }}</td>
            <td style="border:1px solid #000;text-align:center;">{{ $item->unit }}</td>
            <td style="border:1px solid #000;text-align:center;">{{ $item->places ?? '-' }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->quantity }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->price }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->amount() }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->weight ?? '-' }}</td>
        </tr>
    @endforeach
    <tr style="font-weight:bold;">
        <td colspan="6" style="border:1px solid #000;">ИТОГО:</td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalQuantity() }}</td>
        <td style="border:1px solid #000;"></td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalAmount() }}</td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalWeight() ?? '-' }}</td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="10">Всего наименований {{ $data->items->count() }}, на сумму {{ number_format($data->totalAmount(), 2, ',', ' ') }} руб.</td>
    </tr>
    @if($data->storageConditions)
        <tr>
            <td colspan="10"><strong>Условия хранения:</strong> {{ $data->storageConditions }}</td>
        </tr>
    @endif
    <tr><td colspan="10"></td></tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="2">Сдал:</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(должность)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(подпись)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(расшифровка)</td>
        <td colspan="2"></td>
    </tr>
    <tr><td colspan="10"></td></tr>
    <tr>
        <td colspan="2">Принял:</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td colspan="2"></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(должность)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(подпись)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(расшифровка)</td>
        <td colspan="2"></td>
    </tr>
</table>