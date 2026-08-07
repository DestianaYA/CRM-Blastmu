<div class="card">
    <div class="card-body">

        <h5>Saldo Komisi</h5>

        <h2>
            Rp {{ number_format($saldoKomisi,0,',','.') }}
        </h2>

        <form action="{{ route('agent.withdraw') }}" method="POST">
            @csrf

            <div class="form-group">
                <input type="number"
                       name="nominal"
                       class="form-control"
                       placeholder="Nominal Withdraw">
            </div>

            <button class="btn btn-success">
                Withdraw
            </button>

        </form>
        <table class="table table-bordered">

<thead>
<tr>
    <th>Tanggal</th>
    <th>Nominal</th>
    <th>Status</th>
</tr>
</thead>

<tbody>

</tbody>

</table>
    </div>
</div>