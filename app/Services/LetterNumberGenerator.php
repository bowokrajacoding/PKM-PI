namespace App\Services;

use App\Models\Letter;

class LetterNumberGenerator {
    public static function generateArchiveNumber() {
        $date = now()->format('ymd');
        $count = Letter::whereDate('created_at', now()->toDateString())->count() + 1;
        return sprintf("%s/AS/%04d", $date, $count); // ex: 250923/AS/0001
    }

    public static function generateLetterNumber($type='masuk') {
        $year = now()->format('Y');
        $count = Letter::where('type',$type)->whereYear('created_at', now()->year)->count() + 1;
        return sprintf("%03d/%s/%s", $count, strtoupper($type), $year); // ex: 001/MASUK/2025
    }
}
