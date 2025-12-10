<?php
namespace App\Services;

use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EmiService
{
    public function process()
    {
        // get min and max dates
        $minDate = DB::table('loan_details')->min('first_payment_date');
        $maxDate = DB::table('loan_details')->max('last_payment_date');

        if (!$minDate || !$maxDate) {
            throw new \Exception('No loan data exists to process.');
        }

        // build global month list
        $start = Carbon::parse($minDate)->startOfMonth();
        $end = Carbon::parse($maxDate)->startOfMonth();
        $months = [];
        for ($dt = $start->copy(); $dt->lte($end); $dt->addMonth()) {
            $months[] = $dt->format('Y_M'); // e.g. 2019_Feb
        }

        // drop table if exists 
        DB::statement('DROP TABLE IF EXISTS `emi_details`');

        // build CREATE TABLE SQL 
        $colsSql = [];
        foreach ($months as $m) {
            $colsSql[] = "`$m` DECIMAL(12,2) NOT NULL DEFAULT '0.00'";
        }
        $createSql = "CREATE TABLE `emi_details` (
            `clientid` BIGINT UNSIGNED NOT NULL,
            ". implode(",\n", $colsSql) .",
            PRIMARY KEY (`clientid`)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";
        DB::statement($createSql);

        // process each loan row and insert 
        $loans = DB::table('loan_details')->get();
        $rows = 0;
        foreach ($loans as $loan) {
            // work in cents to avoid floating rounding issues
            $loanCents = (int) round($loan->loan_amount * 100);
            $n = (int) $loan->num_of_payment;
            if ($n <= 0) $n = 1;
            $baseCents = intdiv($loanCents, $n);
            $remainder = $loanCents - ($baseCents * $n);

            // create array of month values initialized to 0.00
            $values = array_fill(0, count($months), '0.00');

            // for each payment index compute payment date label and set amount
            for ($i = 0; $i < $n; $i++) {
                $payDate = Carbon::parse($loan->first_payment_date)->addMonths($i);
                $label = $payDate->format('Y_M');
                $idx = array_search($label, $months);
                if ($idx === false) continue; 
                $valueCents = $baseCents;
                if ($i === $n - 1) {
                    $valueCents += $remainder;
                }
                $values[$idx] = number_format($valueCents / 100, 2, '.', '');
            }

            $colList = array_merge(['clientid'], $months);
            $colsBackticked = '`' . implode('`,`', $colList) . '`';

            $valsEscaped = array_merge([$loan->clientid], $values);
            $valsSql = implode(", ", array_map(function($v){
                return is_numeric($v) ? $v : "'".addslashes($v)."'";
            }, $valsEscaped));

            $insertSql = "INSERT INTO `emi_details` ($colsBackticked) VALUES ($valsSql)";
            DB::statement($insertSql);
            $rows++;
        }

        return ['columns' => $months, 'rowsInserted' => $rows];
    }
}
