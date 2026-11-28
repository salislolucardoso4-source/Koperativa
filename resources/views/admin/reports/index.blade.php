@extends('layouts.admin')

@section('title', 'Sentru Relatóriu Finanseiru & Operasionál')
@section('page-title', 'Sentru Relatóriu Finanseiru & Operasionál')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
    <li class="breadcrumb-item active">Relatóriu</li>
@endsection

@section('content')
<div class="container-fluid">
    <div class="row">
        <!-- 1. Accounting & Financial Reports -->
        <div class="col-md-6">
            <div class="card card-outline card-success shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title font-weight-bold text-success mb-0">
                        <i class="fas fa-file-invoice-dollar mr-2"></i> Relatóriu Kontabilidade & Finanseiru
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('admin.reports.balance_sheet') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-balance-scale text-primary mr-2"></i> Balansu Jerál (Neraca / Balance Sheet)
                                </h6>
                                <small class="text-muted">Posisaun finanseira: Ativu (Assets), Obrigasaun (Liabilities) no Patrimóniu (Equity).</small>
                            </div>
                            <span class="badge badge-primary badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.income_statement') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-chart-line text-success mr-2"></i> Relatóriu Lukru & Lakon (Laba Rugi / Income Statement)
                                </h6>
                                <small class="text-muted">Totál reseita funan, taxa admin, multa, reseita aluguer kontra despeza operasionál.</small>
                            </div>
                            <span class="badge badge-success badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.cash_flow') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-money-bill-wave text-info mr-2"></i> Fluksu Kaixa (Arus Kas / Cash Flow)
                                </h6>
                                <small class="text-muted">Mutasaun osan tama (inflow) no osan sai (outflow) husi kaixa no konta banku BNCTL.</small>
                            </div>
                            <span class="badge badge-info badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.accounting.ledger') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-book text-warning mr-2"></i> Buku Boot (Buku Besar / General Ledger)
                                </h6>
                                <small class="text-muted">Rastreiu detalladu débitu no kréditu kada konta COA bazeia ba intervalu data.</small>
                            </div>
                            <span class="badge badge-warning badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- 2. Operational & Product Reports -->
        <div class="col-md-6">
            <div class="card card-outline card-primary shadow-sm mb-4">
                <div class="card-header bg-white">
                    <h5 class="card-title font-weight-bold text-primary mb-0">
                        <i class="fas fa-chart-pie mr-2"></i> Relatóriu Operasionál KSP
                    </h5>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        <a href="{{ route('admin.reports.savings_recap') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-piggy-bank text-emerald mr-2"></i> Rekapitulasaun Poupança (Rekap Simpanan)
                                </h6>
                                <small class="text-muted">Totál saldu poupança Prinsipál, Obrigatória, Voluntária, Depózitu a Prazu.</small>
                            </div>
                            <span class="badge badge-emerald badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.loans_recap') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-hand-holding-usd text-orange mr-2"></i> Rekapitulasaun Kréditu (Rekap Pinjaman)
                                </h6>
                                <small class="text-muted">Totál dezemborsamentu, sisa dívida prinsipál, no taxa pagamentu membru.</small>
                            </div>
                            <span class="badge badge-warning badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.npl') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-exclamation-triangle text-danger mr-2"></i> Relatóriu Kolektibilidade & NPL (Non-Performing Loan)
                                </h6>
                                <small class="text-muted">Klasifikasaun kréditu Lancar, DPK, Kurang Lancar, Diragukan, to'o Macet.</small>
                            </div>
                            <span class="badge badge-danger badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.asset_rental') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-boxes text-purple mr-2"></i> Relatóriu Aset & Aluguer (Asset & Rental Report)
                                </h6>
                                <small class="text-muted">Utilitasaun aset, taxa ocupação no reseita ne'ebé hetan husi aluguer.</small>
                            </div>
                            <span class="badge badge-secondary badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>

                        <a href="{{ route('admin.reports.shu') }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="font-weight-bold mb-1 text-dark">
                                    <i class="fas fa-percentage text-success mr-2"></i> Relatóriu Alokasaun SHU (SHU Distribution)
                                </h6>
                                <small class="text-muted">Kalkulasaun no distribuisaun dividendo SHU ba membru bazeia ba tinan fiskál.</small>
                            </div>
                            <span class="badge badge-success badge-pill"><i class="fas fa-arrow-right"></i></span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
