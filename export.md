composer require rap2hpoutre/fast-excel

web.php
use App\Models\User;
use Rap2hpoutre\FastExcel\FastExcel;

Route::get('/export-excel', function () {
$users = User::all();
    return (new FastExcel($users))->download('users.xlsx');
});
