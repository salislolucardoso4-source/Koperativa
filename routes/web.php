<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AccountingController;
use App\Http\Controllers\Admin\AssetRentalController;
use App\Http\Controllers\Admin\BranchController;
use App\Http\Controllers\Admin\CdaController;
use App\Http\Controllers\Admin\ClientCareController;
use App\Http\Controllers\Admin\CmsContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\GroupController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\Admin\MemberController;
use App\Http\Controllers\Admin\RegionController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SavingController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ShuController;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Member\MemberPortalController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Frontend Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [FrontendController::class, 'index'])->name('home');
Route::post('/api/simulate-loan', [FrontendController::class, 'simulateLoan'])->name('loan.simulate');
Route::post('/register-member', [FrontendController::class, 'registerMember'])->name('frontend.register_member');
Route::post('/client-care/message', [FrontendController::class, 'storeClientCareMessage'])->name('frontend.client_care.store');
Route::get('/verify/member/{token}', [FrontendController::class, 'verifyMember'])->name('member.verify');

// Regional Cascading APIs
Route::get('/api/regions/municipalities', [RegionController::class, 'apiMunicipalities'])->name('api.regions.municipalities');
Route::get('/api/regions/posts/{municipalityId}', [RegionController::class, 'apiPosts'])->name('api.regions.posts');
Route::get('/api/regions/sucos/{postId}', [RegionController::class, 'apiSucos'])->name('api.regions.sucos');
Route::get('/api/regions/aldeias/{sucoId}', [RegionController::class, 'apiAldeias'])->name('api.regions.aldeias');

/*
|--------------------------------------------------------------------------
| Unified Dashboard Redirection
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', function () {
    $user = Auth::user();
    if ($user && method_exists($user, 'hasRole') && $user->hasRole('member')) {
        return redirect()->route('member.dashboard');
    }
    return redirect()->route('admin.dashboard');
})->middleware('auth')->name('dashboard');

/*
|--------------------------------------------------------------------------
| Member Self-Service Portal Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberPortalController::class, 'dashboard'])->name('dashboard');
    Route::get('/statement/{id}', [MemberPortalController::class, 'statement'])->name('statement');
    Route::get('/loans', [MemberPortalController::class, 'loans'])->name('loans');
    Route::get('/loans/{id}/schedule', [MemberPortalController::class, 'loanSchedule'])->name('loan_schedule');
    Route::get('/apply-loan', [MemberPortalController::class, 'createLoanApplication'])->name('apply_loan');
    Route::post('/apply-loan', [MemberPortalController::class, 'storeLoanApplication'])->name('apply_loan.store');
    Route::get('/shu', [MemberPortalController::class, 'shu'])->name('shu');
    Route::get('/receipt/saving/{id}', [MemberPortalController::class, 'savingReceipt'])->name('receipt.saving');
    Route::get('/receipt/loan/{installmentId}', [MemberPortalController::class, 'loanReceipt'])->name('receipt.loan');
});

/*
|--------------------------------------------------------------------------
| Admin Management Routes (AdminLTE)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/switch-branch', [DashboardController::class, 'switchBranch'])->name('switch_branch');

    // Members Management
    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::post('/members/reset-all-passwords', [MemberController::class, 'resetAllPasswords'])->name('members.reset_all_passwords');
    Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show');
    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');
    Route::post('/members/{id}/approve', [MemberController::class, 'approve'])->name('members.approve');
    Route::post('/members/{id}/reset-password', [MemberController::class, 'resetPassword'])->name('members.reset_password');
    Route::post('/members/{id}/photo', [MemberController::class, 'updatePhoto'])->name('members.update_photo');
    Route::get('/members/{id}/card', [MemberController::class, 'card'])->name('members.card');

    // Savings Management
    Route::get('/savings', [SavingController::class, 'index'])->name('savings.index');
    Route::get('/savings/deposit', [SavingController::class, 'createDeposit'])->name('savings.deposit');
    Route::post('/savings/deposit', [SavingController::class, 'storeDeposit'])->name('savings.deposit.store');
    Route::get('/savings/withdrawal', [SavingController::class, 'createWithdrawal'])->name('savings.withdrawal');
    Route::post('/savings/withdrawal', [SavingController::class, 'storeWithdrawal'])->name('savings.withdrawal.store');
    Route::get('/savings/term-deposit', [SavingController::class, 'createTermDeposit'])->name('savings.term_deposit');
    Route::post('/savings/term-deposit', [SavingController::class, 'storeTermDeposit'])->name('savings.term_deposit.store');
    Route::get('/savings/{id}', [SavingController::class, 'show'])->name('savings.show');
    Route::get('/savings/receipt/{id}', [SavingController::class, 'receipt'])->name('savings.receipt');

    // Loans Management
    Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
    Route::get('/loans/{id}', [LoanController::class, 'show'])->name('loans.show');
    Route::post('/loans/{id}/survey', [LoanController::class, 'survey'])->name('loans.survey');
    Route::post('/loans/{id}/approve', [LoanController::class, 'approve'])->name('loans.approve');
    Route::post('/loans/{id}/reject', [LoanController::class, 'reject'])->name('loans.reject');
    Route::post('/loans/{id}/disburse', [LoanController::class, 'disburse'])->name('loans.disburse');
    Route::post('/loans/pay-installment', [LoanController::class, 'payInstallment'])->name('loans.pay_installment');
    Route::get('/loans/receipt/{installmentId}', [LoanController::class, 'receipt'])->name('loans.receipt');

    // Accounting & Journals
    Route::get('/accounting', [AccountingController::class, 'index'])->name('accounting.index');
    Route::get('/accounting/journals', [AccountingController::class, 'journals'])->name('accounting.journals');
    Route::get('/accounting/journals/create', [AccountingController::class, 'createJournal'])->name('accounting.journals.create');
    Route::post('/accounting/journals', [AccountingController::class, 'storeJournal'])->name('accounting.journals.store');
    Route::get('/accounting/ledger', [AccountingController::class, 'ledger'])->name('accounting.ledger');

    // SHU Distribution
    Route::get('/shu', [ShuController::class, 'index'])->name('shu.index');
    Route::get('/shu/create', [ShuController::class, 'create'])->name('shu.create');
    Route::post('/shu', [ShuController::class, 'store'])->name('shu.store');
    Route::get('/shu/{id}', [ShuController::class, 'show'])->name('shu.show');
    Route::post('/shu/{id}/finalize', [ShuController::class, 'finalize'])->name('shu.finalize');

    // Cooperative Assets & Rental Transactions
    Route::get('/assets', [AssetRentalController::class, 'index'])->name('assets.index');
    Route::get('/assets/create', [AssetRentalController::class, 'createAsset'])->name('assets.create');
    Route::post('/assets', [AssetRentalController::class, 'storeAsset'])->name('assets.store');
    Route::get('/assets/{id}/edit', [AssetRentalController::class, 'editAsset'])->name('assets.edit');
    Route::put('/assets/{id}', [AssetRentalController::class, 'updateAsset'])->name('assets.update');

    Route::get('/rentals', [AssetRentalController::class, 'rentalIndex'])->name('rentals.index');
    Route::get('/rentals/create', [AssetRentalController::class, 'createRental'])->name('rentals.create');
    Route::post('/rentals', [AssetRentalController::class, 'storeRental'])->name('rentals.store');
    Route::get('/rentals/{id}', [AssetRentalController::class, 'showRental'])->name('rentals.show');
    Route::post('/rentals/{id}/pay', [AssetRentalController::class, 'payRental'])->name('rentals.pay');
    Route::post('/rentals/{id}/complete', [AssetRentalController::class, 'completeRental'])->name('rentals.complete');
    Route::get('/rentals/{id}/receipt', [AssetRentalController::class, 'receiptRental'])->name('rentals.receipt');

    // Financial & Operational Reports
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/balance-sheet', [ReportController::class, 'balanceSheet'])->name('reports.balance_sheet');
    Route::get('/reports/income-statement', [ReportController::class, 'incomeStatement'])->name('reports.income_statement');
    Route::get('/reports/cash-flow', [ReportController::class, 'cashFlow'])->name('reports.cash_flow');
    Route::get('/reports/savings-recap', [ReportController::class, 'savingsRecap'])->name('reports.savings_recap');
    Route::get('/reports/loans-recap', [ReportController::class, 'loansRecap'])->name('reports.loans_recap');
    Route::get('/reports/npl', [ReportController::class, 'nplReport'])->name('reports.npl');
    Route::get('/reports/asset-rental', [ReportController::class, 'assetRentalReport'])->name('reports.asset_rental');
    Route::get('/reports/shu', [ReportController::class, 'shuReport'])->name('reports.shu');

    // System Settings & Localization
    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');

    // Website Frontpage CMS
    Route::resource('cms', CmsContentController::class)->names('cms');
    Route::post('/cms/{id}/toggle', [CmsContentController::class, 'togglePublish'])->name('cms.toggle');

    // Administrative Regions CRUD
    Route::get('/regions', [RegionController::class, 'index'])->name('regions.index');
    Route::post('/regions/municipalities', [RegionController::class, 'storeMunicipality'])->name('regions.municipalities.store');
    Route::put('/regions/municipalities/{id}', [RegionController::class, 'updateMunicipality'])->name('regions.municipalities.update');
    Route::delete('/regions/municipalities/{id}', [RegionController::class, 'destroyMunicipality'])->name('regions.municipalities.destroy');

    Route::post('/regions/posts', [RegionController::class, 'storePost'])->name('regions.posts.store');
    Route::put('/regions/posts/{id}', [RegionController::class, 'updatePost'])->name('regions.posts.update');
    Route::delete('/regions/posts/{id}', [RegionController::class, 'destroyPost'])->name('regions.posts.destroy');

    Route::post('/regions/sucos', [RegionController::class, 'storeSuco'])->name('regions.sucos.store');
    Route::put('/regions/sucos/{id}', [RegionController::class, 'updateSuco'])->name('regions.sucos.update');
    Route::delete('/regions/sucos/{id}', [RegionController::class, 'destroySuco'])->name('regions.sucos.destroy');

    Route::post('/regions/aldeias', [RegionController::class, 'storeAldeia'])->name('regions.aldeias.store');
    Route::put('/regions/aldeias/{id}', [RegionController::class, 'updateAldeia'])->name('regions.aldeias.update');
    Route::delete('/regions/aldeias/{id}', [RegionController::class, 'destroyAldeia'])->name('regions.aldeias.destroy');

    // Branches (Full CRUD)
    Route::get('/branches', [BranchController::class, 'index'])->name('branches.index');
    Route::get('/branches/create', [BranchController::class, 'create'])->name('branches.create');
    Route::post('/branches', [BranchController::class, 'store'])->name('branches.store');
    Route::get('/branches/{id}', [BranchController::class, 'show'])->name('branches.show');
    Route::get('/branches/{id}/edit', [BranchController::class, 'edit'])->name('branches.edit');
    Route::put('/branches/{id}', [BranchController::class, 'update'])->name('branches.update');
    Route::delete('/branches/{id}', [BranchController::class, 'destroy'])->name('branches.destroy');

    // Groups (Naran Grupu) CRUD
    Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
    Route::get('/groups/create', [GroupController::class, 'create'])->name('groups.create');
    Route::post('/groups', [GroupController::class, 'store'])->name('groups.store');
    Route::get('/groups/{id}/edit', [GroupController::class, 'edit'])->name('groups.edit');
    Route::put('/groups/{id}', [GroupController::class, 'update'])->name('groups.update');
    Route::delete('/groups/{id}', [GroupController::class, 'destroy'])->name('groups.destroy');

    // CDA & Re-investimentu Grupu CRUD
    Route::get('/cdas', [CdaController::class, 'index'])->name('cdas.index');
    Route::get('/cdas/create', [CdaController::class, 'create'])->name('cdas.create');
    Route::post('/cdas', [CdaController::class, 'store'])->name('cdas.store');
    Route::get('/cdas/{id}', [CdaController::class, 'show'])->name('cdas.show');
    Route::get('/cdas/{id}/edit', [CdaController::class, 'edit'])->name('cdas.edit');
    Route::put('/cdas/{id}', [CdaController::class, 'update'])->name('cdas.update');
    Route::delete('/cdas/{id}', [CdaController::class, 'destroy'])->name('cdas.destroy');

    Route::post('/cdas/{id}/groups', [CdaController::class, 'storeGroup'])->name('cdas.groups.store');
    Route::put('/cdas/{id}/groups/{groupId}', [CdaController::class, 'updateGroup'])->name('cdas.groups.update');
    Route::delete('/cdas/{id}/groups/{groupId}', [CdaController::class, 'destroyGroup'])->name('cdas.groups.destroy');

    Route::post('/cdas/{id}/officers', [CdaController::class, 'storeOfficer'])->name('cdas.officers.store');
    Route::put('/cdas/{id}/officers/{officerId}', [CdaController::class, 'updateOfficer'])->name('cdas.officers.update');
    Route::delete('/cdas/{id}/officers/{officerId}', [CdaController::class, 'destroyOfficer'])->name('cdas.officers.destroy');

    // Client Care / Atendimentu Kliente (WhatsApp Links & Messages) CRUD
    Route::get('/client-cares', [ClientCareController::class, 'index'])->name('client_cares.index');
    Route::get('/client-cares/create', [ClientCareController::class, 'create'])->name('client_cares.create');
    Route::post('/client-cares', [ClientCareController::class, 'store'])->name('client_cares.store');
    Route::get('/client-cares/{id}/edit', [ClientCareController::class, 'edit'])->name('client_cares.edit');
    Route::put('/client-cares/{id}', [ClientCareController::class, 'update'])->name('client_cares.update');
    Route::delete('/client-cares/{id}', [ClientCareController::class, 'destroy'])->name('client_cares.destroy');
    Route::post('/client-cares/{id}/toggle', [ClientCareController::class, 'toggleActive'])->name('client_cares.toggle');
    Route::put('/client-care-messages/{messageId}', [ClientCareController::class, 'updateMessageStatus'])->name('client_cares.messages.update');
    Route::delete('/client-care-messages/{messageId}', [ClientCareController::class, 'destroyMessage'])->name('client_cares.messages.destroy');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [\App\Http\Controllers\ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [\App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [\App\Http\Controllers\ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
