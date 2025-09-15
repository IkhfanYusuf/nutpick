<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Criterion;


class MatrixController extends Controller
{
    public function index()
    {
        $criteria = Criterion::all();
        return view('matrix.index', ['criteria' => $criteria]);
    }

    public function calculate(Request $request)
    {
        $criteria = Criterion::all();
        $n = $criteria->count();

        // Ambil input pairwise dari form
        $matrix = [];
        foreach ($criteria as $i => $row) {
            foreach ($criteria as $j => $col) {
                if ($i == $j) {
                    $matrix[$i][$j] = 1; // diagonal = 1
                } else {
                    $key = "pair_{$i}_{$j}";
                    $matrix[$i][$j] = (float) $request->input($key, 1);
                }
            }
        }

        // Normalisasi matriks & hitung bobot
        $colSums = [];
        for ($j = 0; $j < $n; $j++) {
            $colSums[$j] = array_sum(array_column($matrix, $j));
        }

        $normalized = [];
        $weights = [];
        for ($i = 0; $i < $n; $i++) {
            $rowSum = 0;
            for ($j = 0; $j < $n; $j++) {
                $normalized[$i][$j] = $matrix[$i][$j] / $colSums[$j];
                $rowSum += $normalized[$i][$j];
            }
            $weights[$i] = $rowSum / $n;
        }

        return view('matrix.result', compact('criteria', 'matrix', 'normalized', 'weights'));
    }
}
