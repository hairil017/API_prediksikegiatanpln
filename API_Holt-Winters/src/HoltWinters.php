<?php

/**
 * HoltWinters – Triple Exponential Smoothing (Holt-Winters).
 *
 * Logika dipindahkan dari PrediksiController (sistemplngalesong).
 * - Data: array nilai Yₜ (jam desimal), urut: tanggal → waktu_mulai → id.
 * - Pembagian: 80% training, 20% testing.
 * - Inisialisasi: L₀ = rata-rata 5 data pertama, T₀ = kenaikan gradual, S₀ = Y₁−(L₀+T₀).
 * - Rumus: Fₜ = Lₜ₋₁ + Tₜ₋₁ + Sₜ₋₁; Lₜ, Tₜ, Sₜ sesuai Holt-Winters additive.
 * - MAPE hanya dihitung dari data testing (20% terakhir).
 */
class HoltWinters
{
    /** Parameter default (α, β, γ) – Kelompok 1 Perbaikan Meteran */
    public const ALPHA_DEFAULT = 0.3;
    public const BETA_DEFAULT = 0.4;
    public const GAMMA_DEFAULT = 0.1;

    /**
     * Pembagian dataset: 80% training, 20% testing.
     * MAPE hanya dihitung dari data testing (20%).
     */
    public function getTrainTestSplit(int $n): array
    {
        if ($n < 2) {
            return [0, 0];
        }
        $testingCount = max(1, (int) round($n * 0.20));
        $trainingCount = $n - $testingCount;
        return [$trainingCount, $testingCount];
    }

    /**
     * Inisialisasi Holt-Winters (t=0).
     * L₀ = rata-rata 5 data pertama; T₀ = kenaikan gradual; S₀ = Y₁ − (L₀ + T₀).
     */
    public function initializeHoltWinters(array $data): array
    {
        $n = count($data);
        $first5 = array_slice($data, 0, min(5, $n));
        $L0 = array_sum($first5) / count($first5);
        $Y1 = $data[0];
        $T0 = $n > 1 ? round(($data[$n - 1] - $data[0]) / ($n * 18), 5) : 0.00024;
        $S0 = $Y1 - ($L0 + $T0);
        return [
            'level' => $L0,
            'trend' => $T0,
            'seasonal' => $S0,
            'skipFirstUpdate' => true,
        ];
    }

    /**
     * Satu langkah Holt-Winters: Fₜ = Lₜ₋₁ + Tₜ₋₁ + Sₜ₋₁, lalu update Lₜ, Tₜ, Sₜ.
     */
    public function holtWintersStep(float $Yt, float $Lprev, float $Tprev, float $Sprev, float $alpha, float $beta, float $gamma, bool $skipUpdate): array
    {
        $Ft = $Lprev + $Tprev + $Sprev;
        if ($skipUpdate) {
            return ['forecast' => $Ft, 'level' => $Lprev, 'trend' => $Tprev, 'seasonal' => $Sprev];
        }
        $Lt = $alpha * ($Yt - $Sprev) + (1 - $alpha) * ($Lprev + $Tprev);
        $Tt = $beta * ($Lt - $Lprev) + (1 - $beta) * $Tprev;
        $St = $gamma * ($Yt - $Lt) + (1 - $gamma) * $Sprev;
        return ['forecast' => $Ft, 'level' => $Lt, 'trend' => $Tt, 'seasonal' => $St];
    }

    /**
     * Menjalankan Holt-Winters untuk seluruh data.
     * Mengembalikan: levels, trends, seasonals, forecasts, nextForecast.
     */
    public function runHoltWinters(array $data, float $alpha, float $beta, float $gamma, array $init): array
    {
        $n = count($data);
        if ($n === 0) {
            throw new InvalidArgumentException('Data tidak cukup untuk prediksi');
        }

        $L = $init['level'] ?? 0.0;
        $T = $init['trend'] ?? 0.0;
        $S = $init['seasonal'] ?? 0.0;
        $skipFirst = $init['skipFirstUpdate'] ?? false;

        $levels = [];
        $trends = [];
        $seasonals = [];
        $forecasts = [];

        for ($t = 0; $t < $n; $t++) {
            $Yt = $data[$t];
            $step = $this->holtWintersStep($Yt, $L, $T, $S, $alpha, $beta, $gamma, $t === 0 && $skipFirst);
            $forecasts[] = $step['forecast'];
            $levels[] = $step['level'];
            $trends[] = $step['trend'];
            $seasonals[] = $step['seasonal'];
            $L = $step['level'];
            $T = $step['trend'];
            $S = $step['seasonal'];
        }

        $nextForecast = $L + $T + $S;
        return [
            'levels' => $levels,
            'trends' => $trends,
            'seasonals' => $seasonals,
            'forecasts' => $forecasts,
            'lastLevel' => $L,
            'lastTrend' => $T,
            'nextForecast' => max(0, $nextForecast),
        ];
    }

    /**
     * MAPE hanya pada data testing. APE dibulatkan 2 desimal; MAPE dibulatkan 2 desimal.
     */
    public function calculateMAPE(array $actual, array $forecasts, int $testingStartIdx, int $testingCount): float
    {
        $n = count($actual);
        if ($n < 2 || $testingCount < 1 || $testingStartIdx + $testingCount > $n) {
            return 0.0;
        }
        $errors = [];
        for ($i = $testingStartIdx; $i < $testingStartIdx + $testingCount && $i < $n; $i++) {
            if (isset($forecasts[$i]) && $actual[$i] > 0) {
                $ape = abs(($actual[$i] - $forecasts[$i]) / $actual[$i]) * 100;
                $errors[] = round($ape, 2);
            }
        }
        if (empty($errors)) {
            return 0.0;
        }
        return round(array_sum($errors) / count($errors), 2);
    }

    /**
     * Mencari parameter (α, β, γ) terbaik berdasarkan MAPE minimal (grid search).
     */
    public function findBestParameters(array $data, int $period = 12): array
    {
        $best = ['alpha' => 0.3, 'beta' => 0.4, 'gamma' => 0.1];
        $n = count($data);
        if ($n < 4) {
            return $best;
        }
        $minMape = INF;
        foreach ([0.2, 0.4, 0.6] as $a) {
            foreach ([0.2, 0.4, 0.6] as $b) {
                foreach ([0.2, 0.4] as $g) {
                    try {
                        $init = $this->initializeHoltWinters($data);
                        $res = $this->runHoltWinters($data, $a, $b, $g, $init);
                        [$trainCnt, $testCnt] = $this->getTrainTestSplit($n);
                        $startIdx = $n - $testCnt;
                        $mape = $this->calculateMAPE($data, $res['forecasts'], $startIdx, $testCnt);
                        if ($mape < $minMape) {
                            $minMape = $mape;
                            $best = ['alpha' => $a, 'beta' => $b, 'gamma' => $g];
                        }
                    } catch (Throwable $e) {
                        continue;
                    }
                }
            }
        }
        return $best;
    }

    /**
     * Double Exponential Smoothing (fallback / alternatif).
     */
    public function calculateDoubleExponentialSmoothing(array $data, float $alpha, float $beta): array
    {
        $n = count($data);
        if ($n === 1) {
            return [
                'levels' => [$data[0]], 'trends' => [0.0], 'forecasts' => [$data[0]],
                'lastLevel' => $data[0], 'lastTrend' => 0.0, 'nextForecast' => $data[0],
                'seasonals' => [0.0],
            ];
        }
        $L = $data[0];
        $T = $data[1] - $data[0];
        $levels = [$L];
        $trends = [$T];
        $forecasts = [$L + $T];
        for ($i = 1; $i < $n; $i++) {
            $L = $alpha * $data[$i] + (1 - $alpha) * ($L + $T);
            $T = $beta * ($L - $levels[$i - 1]) + (1 - $beta) * $T;
            $levels[] = $L;
            $trends[] = $T;
            $forecasts[] = $L + $T;
        }
        return [
            'levels' => $levels,
            'trends' => $trends,
            'forecasts' => $forecasts,
            'seasonals' => array_fill(0, $n, 0.0),
            'lastLevel' => $L,
            'lastTrend' => $T,
            'nextForecast' => max(0, $L + $T),
        ];
    }

    /**
     * Proses prediksi penuh: data + optional params.
     * Mengembalikan: success, nextForecast, mape, levels, trends, params.
     *
     * @param array $data Array nilai historis (Yₜ jam desimal)
     * @param float|null $alpha Null = pakai default atau auto (isK1=false)
     * @param float|null $beta
     * @param float|null $gamma
     * @param bool $useFixedParams True = pakai ALPHA_DEFAULT, BETA_DEFAULT, GAMMA_DEFAULT (untuk K1)
     */
    public function predict(array $data, ?float $alpha = null, ?float $beta = null, ?float $gamma = null, bool $useFixedParams = false): array
    {
        $data = array_values(array_map('floatval', $data));
        if (count($data) < 2) {
            return ['success' => false, 'message' => 'Data historis minimal 2 titik'];
        }

        $n = count($data);
        [$trainingCount, $testingCount] = $this->getTrainTestSplit($n);
        $testingStartIdx = $n - $testingCount;

        if ($useFixedParams) {
            $alpha = $alpha ?? self::ALPHA_DEFAULT;
            $beta = $beta ?? self::BETA_DEFAULT;
            $gamma = $gamma ?? self::GAMMA_DEFAULT;
            $params = ['alpha' => $alpha, 'beta' => $beta, 'gamma' => $gamma];
            $init = $this->initializeHoltWinters($data);
        } else {
            $params = $this->findBestParameters($data, 12);
            $alpha = $params['alpha'];
            $beta = $params['beta'];
            $gamma = $params['gamma'];
            $init = $this->initializeHoltWinters($data);
        }

        $result = $this->runHoltWinters($data, $alpha, $beta, $gamma, $init);
        $mape = $this->calculateMAPE($data, $result['forecasts'], $testingStartIdx, $testingCount);
        $displayForecast = max(0.0, $result['nextForecast']);

        return [
            'success' => true,
            'nextForecast' => $displayForecast,
            'mape' => round($mape, 2),
            'levels' => $result['levels'],
            'trends' => $result['trends'],
            'forecasts' => $result['forecasts'],
            'lastLevel' => $result['lastLevel'],
            'lastTrend' => $result['lastTrend'],
            'params' => $params,
            'trainCount' => $trainingCount,
            'testCount' => $testingCount,
        ];
    }
}
