@extends('layouts.app')

@section('content')

<h1>AIRO Travel Insurance Quotation</h1>

<form id="quotation-form">

    <div>
        <label>Age(s)</label>
        <select name="age" multiple required>
            @foreach(config('quotation.age_loads') as $range)
                @for($age = $range['min']; $age <= $range['max']; $age++)
                    <option value="{{ $age }}">{{ $age }}</option>
                @endfor
            @endforeach
        </select>
    </div>

    <div>
        <label>Currency</label>
        <select name="currency_id" required>
            @foreach(config('quotation.currencies') as $currency)
                <option value="{{ $currency }}">{{ $currency }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <label>Start Date</label>
        <input type="date" name="start_date" required>
    </div>

    <div>
        <label>End Date</label>
        <input type="date" name="end_date" required>
    </div>

    <button type="submit">Generate</button>

</form>

<hr>

<div id="result">
    <p><strong>Total:</strong> <span id="total"></span></p>
    <p><strong>Currency:</strong> <span id="currency"></span></p>
    <p><strong>Quotation ID:</strong> <span id="quotation_id"></span></p>
</div>

@endsection