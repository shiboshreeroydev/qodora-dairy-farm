<?php
namespace App\Support;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class Dairy {
    public static function defaults(): array {
        return [
            'farm_name'=>'Qodora Dairy Farm','farm_address'=>'Banani, Dhaka, Bangladesh','farm_phone'=>'',
            'currency'=>'৳','default_milk_price'=>'80','sessions_per_day'=>'3','invoice_prefix'=>'INV',
            'logo'=>'',
        ];
    }
    public static function setting(string $key, $default=null) {
        static $cache=null;
        if ($cache===null) {
            $cache=self::defaults();
            try { if (Schema::hasTable('settings')) foreach (Setting::all() as $s) $cache[$s->key]=$s->value; } catch (\Throwable $e) {}
        }
        return $cache[$key] ?? $default;
    }
    public static function money($v): string {
        return self::setting('currency','৳').' '.number_format((float)$v,2);
    }
    public static function num($v,$d=2): string { return number_format((float)$v,$d); }
    public static function alerts(): array {
        $today=now()->toDateString(); $alerts=[];
        try {
            $milking=DB::table('animals')->where('status','milking')->count();
            $recorded=DB::table('milk_records')->where('record_date',$today)->count();
            if ($milking>$recorded) $alerts[]=['type'=>'danger','icon'=>'fa-triangle-exclamation','text'=>($milking-$recorded).' milking animal(s) missing today\'s milk record','url'=>route('milk.index')];
            $vac=DB::table('health_records')->whereNotNull('next_due_date')->where('next_due_date','<=',now()->addDays(7)->toDateString())->count();
            if ($vac) $alerts[]=['type'=>'warning','icon'=>'fa-syringe','text'=>$vac.' vaccination/health item(s) due within 7 days','url'=>route('module.index','health')];
            $calv=DB::table('breeding_records')->whereNotNull('expected_calving_date')->whereBetween('expected_calving_date',[$today,now()->addDays(30)->toDateString()])->count();
            if ($calv) $alerts[]=['type'=>'info','icon'=>'fa-baby','text'=>$calv.' calving(s) expected within 30 days','url'=>route('module.index','breeding')];
            $low=DB::table('feed_items')->whereColumn('stock_qty','<=','reorder_level')->count()
                +DB::table('inventory_items')->whereColumn('stock_qty','<=','reorder_level')->count();
            if ($low) $alerts[]=['type'=>'warning','icon'=>'fa-boxes-stacked','text'=>$low.' feed/inventory item(s) at low stock','url'=>route('module.index','feed')];
            $wd=DB::table('health_records')->where('withdrawal_days','>',0)
                ->whereRaw("date(record_date, '+' || withdrawal_days || ' days') >= ?",[$today])->count();
            if ($wd) $alerts[]=['type'=>'danger','icon'=>'fa-ban','text'=>$wd.' animal(s) in milk-withdrawal period — do not sell that milk','url'=>route('module.index','health')];
        } catch (\Throwable $e) {}
        return $alerts;
    }
    /** Inline SVG line chart. $points: [['label'=>..,'value'=>..],...] */
    public static function lineChart(array $points, int $w=720, int $h=220, string $color='#2563eb'): string {
        if (!$points) return '<p class="text-gray-400 text-sm py-8 text-center">No data yet</p>';
        $max=max(array_column($points,'value'))?:1; $min=0;
        $padL=44;$padR=10;$padT=14;$padB=28; $iw=$w-$padL-$padR; $ih=$h-$padT-$padB;
        $n=count($points); $coords=[];
        foreach ($points as $i=>$p) {
            $x=$padL+($n>1?$iw*$i/($n-1):$iw/2);
            $y=$padT+$ih-($p['value']-$min)/($max-$min?:1)*$ih;
            $coords[]=round($x,1).','.round($y,1);
        }
        $svg='<svg viewBox="0 0 '.$w.' '.$h.'" class="w-full" role="img">';
        for ($g=0;$g<=4;$g++){ $y=$padT+$ih*$g/4; $val=$max*(1-$g/4);
            $svg.='<line x1="'.$padL.'" y1="'.$y.'" x2="'.($w-$padR).'" y2="'.$y.'" stroke="#e5e7eb"/><text x="'.($padL-6).'" y="'.($y+4).'" font-size="10" fill="#9ca3af" text-anchor="end">'.round($val).'</text>'; }
        $svg.='<polyline fill="none" stroke="'.$color.'" stroke-width="2.5" points="'.implode(' ',$coords).'"/>';
        foreach ($coords as $i=>$c){ [$x,$y]=explode(',',$c);
            $svg.='<circle cx="'.$x.'" cy="'.$y.'" r="3" fill="'.$color.'"><title>'.e($points[$i]['label']).': '.e($points[$i]['value']).'</title></circle>'; }
        $step=max(1,intval(ceil($n/8)));
        foreach ($points as $i=>$p){ if($i%$step) continue; $x=$padL+($n>1?$iw*$i/($n-1):$iw/2);
            $svg.='<text x="'.$x.'" y="'.($h-8).'" font-size="10" fill="#9ca3af" text-anchor="middle">'.e($p['label']).'</text>'; }
        return $svg.'</svg>';
    }
    public static function barChart(array $points, int $w=720, int $h=220, string $color='#16a34a'): string {
        if (!$points) return '<p class="text-gray-400 text-sm py-8 text-center">No data yet</p>';
        $max=max(array_column($points,'value'))?:1;
        $padL=44;$padR=10;$padT=14;$padB=28; $iw=$w-$padL-$padR; $ih=$h-$padT-$padB;
        $n=count($points); $bw=$iw/$n*0.62; $gap=$iw/$n;
        $svg='<svg viewBox="0 0 '.$w.' '.$h.'" class="w-full" role="img">';
        for ($g=0;$g<=4;$g++){ $y=$padT+$ih*$g/4; $val=$max*(1-$g/4);
            $svg.='<line x1="'.$padL.'" y1="'.$y.'" x2="'.($w-$padR).'" y2="'.$y.'" stroke="#e5e7eb"/><text x="'.($padL-6).'" y="'.($y+4).'" font-size="10" fill="#9ca3af" text-anchor="end">'.round($val).'</text>'; }
        foreach ($points as $i=>$p){ $bh=$p['value']/$max*$ih; $x=$padL+$gap*$i+($gap-$bw)/2; $y=$padT+$ih-$bh;
            $svg.='<rect x="'.round($x,1).'" y="'.round($y,1).'" width="'.round($bw,1).'" height="'.round($bh,1).'" rx="3" fill="'.$color.'"><title>'.e($p['label']).': '.e($p['value']).'</title></rect>';
            $svg.='<text x="'.round($x+$bw/2,1).'" y="'.($h-8).'" font-size="10" fill="#9ca3af" text-anchor="middle">'.e($p['label']).'</text>'; }
        return $svg.'</svg>';
    }
}
