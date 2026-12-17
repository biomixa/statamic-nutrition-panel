@php
    $rows = $nutrition->rows();
    $hasPercent = collect($rows)->contains(fn ($row) => $row['percent'] !== null);
@endphp
<table class="nutrition-panel">
    <caption>{{ $caption }}@if ($nutrition->serving !== '') ({{ $nutrition->serving }})@endif</caption>
    <thead>
        <tr>
            <th scope="col">Nutrient</th>
            <th scope="col">Amount</th>
            @if ($hasPercent)
                <th scope="col"><abbr title="Percent Daily Value">% DV</abbr>*</th>
            @endif
        </tr>
    </thead>
    <tbody>
        @if ($nutrition->calories !== null)
            <tr>
                <th scope="row">Calories</th>
                <td>{{ $nutrition::format($nutrition->calories) }}</td>
                @if ($hasPercent)
                    <td></td>
                @endif
            </tr>
        @endif
        @foreach ($rows as $row)
            <tr data-indent="{{ $row['indent'] }}">
                <th scope="row">{{ $row['label'] }}</th>
                <td>{{ $row['amount'] }}</td>
                @if ($hasPercent)
                    <td>{{ $row['percent'] }}</td>
                @endif
            </tr>
        @endforeach
    </tbody>
    @if ($hasPercent)
        <tfoot>
            <tr><td colspan="3">* Percent Daily Values are based on a 2,000 calorie diet.</td></tr>
        </tfoot>
    @endif
</table>
