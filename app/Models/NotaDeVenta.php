<?php

namespace App\Models;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class NotaDeVenta extends Model
{
     public static function buscarPorNumero(string $ndvNumero): ?object
    {
        $sql = '
            SELECT *
            FROM NOTA_VENTA@LINK_AD
            WHERE TRIM(NDV_NUMERO) = :num
            FETCH FIRST 1 ROWS ONLY
        ';

        return DB::connection('oracle')->selectOne($sql, [
            'num' => trim($ndvNumero)
        ]);
    }
}