<table>
    <tr><td colspan="9" style="text-align:right;font-size:9pt;">Унифицированная форма № МХ-3</td></tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="2"><strong>Организация-хранитель:</strong></td>
        <td colspan="7">{{ $data->keeper->name }}</td>
    </tr>
    <tr>
        <td colspan="2">ИНН/КПП:</td>
        <td colspan="7">{{ $data->keeper->innKpp() }}</td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="2"><strong>Организация-поклажедатель:</strong></td>
        <td colspan="7">{{ $data->depositor->name }}</td>
    </tr>
    <tr>
        <td colspan="2">ИНН/КПП:</td>
        <td colspan="7">{{ $data->depositor->innKpp() }}</td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="9" style="text-align:center;font-weight:bold;font-size:14pt;">АКТ № {{ $data->number }}</td>
    </tr>
    <tr>
        <td colspan="9" style="text-align:center;font-weight:bold;">О ВОЗВРАТЕ ТОВАРНО-МАТЕРИАЛЬНЫХ ЦЕННОСТЕЙ, СДАННЫХ НА ХРАНЕНИЕ</td>
    </tr>
    <tr>
        <td colspan="9" style="text-align:center;">от {{ $data->returnDate ? $data->returnDate->format('d.m.Y') : $data->formattedDate() }}</td>
    </tr>
    <tr>
        <td colspan="9" style="font-style:italic;">К акту о приеме-передаче № {{ $data->number }} от {{ $data->formattedDate() }}</td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr style="font-weight:bold;background-color:#e0e0e0;">
        <td style="border:1px solid #000;text-align:center;">№</td>
        <td style="border:1px solid #000;text-align:center;">Наименование ТМЦ</td>
        <td style="border:1px solid #000;text-align:center;">Характеристика</td>
        <td style="border:1px solid #000;text-align:center;">Ед.изм.</td>
        <td style="border:1px solid #000;text-align:center;">Принято</td>
        <td style="border:1px solid #000;text-align:center;">Возвращено</td>
        <td style="border:1px solid #000;text-align:center;">Цена</td>
        <td style="border:1px solid #000;text-align:center;">Сумма</td>
        <td style="border:1px solid #000;text-align:center;">Примечание</td>
    </tr>
    @foreach($data->items as $index => $item)
        <tr>
            <td style="border:1px solid #000;text-align:center;">{{ $index + 1 }}</td>
            <td style="border:1px solid #000;">{{ $item->name }}</td>
            <td style="border:1px solid #000;">{{ $item->characteristics ?? '' }}</td>
            <td style="border:1px solid #000;text-align:center;">{{ $item->unit }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->quantity }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->returnedQuantity ?? $item->quantity }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->price }}</td>
            <td style="border:1px solid #000;text-align:right;">{{ $item->returnedAmount() }}</td>
            <td style="border:1px solid #000;"></td>
        </tr>
    @endforeach
    <tr style="font-weight:bold;">
        <td colspan="4" style="border:1px solid #000;">ИТОГО:</td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalQuantity() }}</td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalReturnedQuantity() }}</td>
        <td style="border:1px solid #000;"></td>
        <td style="border:1px solid #000;text-align:right;">{{ $data->totalReturnedAmount() }}</td>
        <td style="border:1px solid #000;"></td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="9">Всего возвращено наименований {{ $data->items->count() }}, на сумму {{ number_format($data->totalReturnedAmount(), 2, ',', ' ') }} руб.</td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="2">Возвратил:</td>
        <td colspan="2">{{ $data->returnedBy ?? '________________' }}</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(должность)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(подпись)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(расшифровка)</td>
        <td></td>
    </tr>
    <tr><td colspan="9"></td></tr>
    <tr>
        <td colspan="2">Принял:</td>
        <td colspan="2">{{ $data->receivedBy ?? '________________' }}</td>
        <td colspan="2">________________</td>
        <td colspan="2">________________</td>
        <td></td>
    </tr>
    <tr>
        <td colspan="2"></td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(должность)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(подпись)</td>
        <td colspan="2" style="font-size:8pt;text-align:center;">(расшифровка)</td>
        <td></td>
    </tr>
</table>