<?php
namespace Database\Seeders;
use App\Models\Animal;
use App\Models\Customer;
use App\Models\Invoice;
use App\Models\MilkRecord;
use App\Models\MilkSale;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;
use App\Support\Dairy;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder {
    public function run(): void {
        mt_srand(20261220);
        foreach (Dairy::defaults() as $k=>$v) Setting::updateOrCreate(['key'=>$k],['value'=>$v]);
        Setting::updateOrCreate(['key'=>'farm_phone'],['value'=>'01700-000000']);
        User::updateOrCreate(['email'=>'admin@qodora.local'],['name'=>'Shiboshree Roy','role'=>'admin','is_active'=>true,'password'=>Hash::make('admin123'),'phone'=>'01700-000000']);
        User::updateOrCreate(['email'=>'manager@qodora.local'],['name'=>'Farm Manager','role'=>'manager','is_active'=>true,'password'=>Hash::make('manager123')]);
        User::updateOrCreate(['email'=>'staff@qodora.local'],['name'=>'Farm Staff','role'=>'staff','is_active'=>true,'password'=>Hash::make('staff123')]);

        $defs=[
            ['QDF-001','Lalita','Holstein Friesian','cow','milking',18,'Shed A',40],
            ['QDF-002','Kali','Holstein Friesian','cow','milking',16,'Shed A',65],
            ['QDF-003','Maya','Sahiwal Cross','cow','milking',12,'Shed A',90],
            ['QDF-004','Rani','Jersey Cross','cow','milking',14,'Shed A',25],
            ['QDF-005','Shundori','Holstein Friesian','cow','milking',19,'Shed B',120],
            ['QDF-006','Dola','Local Deshi','cow','milking',8,'Shed B',150],
            ['QDF-007','Champa','Sahiwal','cow','milking',11,'Shed B',200],
            ['QDF-008','Buri','Holstein Cross','cow','milking',6,'Shed B',280],
            ['QDF-009','Moyna','Murrah','buffalo','milking',9,'Shed C',80],
            ['QDF-010','Tara','Holstein Friesian','cow','pregnant',0,'Shed A',null],
            ['QDF-011','Nila','Jersey Cross','cow','dry',0,'Shed B',null],
            ['QDF-012','Pori','Holstein Cross','cow','calf',0,'Calf Pen',null],
            ['QDF-013','Raja','Sahiwal','cow','calf',0,'Calf Pen',null],
            ['QDF-014','Ganga','Local Deshi','cow','milking',10,'Shed C',55],
        ];
        $animals=[];
        foreach ($defs as $i=>[$tag,$name,$breed,$type,$status,$base,$section,$dim]) {
            $animals[$tag]=Animal::updateOrCreate(['tag'=>$tag],[
                'name'=>$name,'breed'=>$breed,'type'=>$type,'status'=>$status,'section'=>$section,
                'gender'=>$tag==='QDF-013'?'male':'female',
                'dob'=>now()->subYears($status==='calf'?1:4+($i%4))->subMonths($i*2)->toDateString(),
                'purchase_date'=>now()->subYears(2)->subDays($i*17)->toDateString(),
                'purchase_price'=>120000+$i*8500,
                'last_calving_date'=>$dim? now()->subDays($dim)->toDateString():null,
                'mother_tag'=>$i>10?'QDF-001':null]);
            $animals[$tag]->base=$base;
        }
        $milking=collect($animals)->filter(fn($a)=>$a->status==='milking');
        $dailyProduction=[];
        for ($d=44;$d>=0;$d--) {
            $date=now()->subDays($d)->toDateString(); $dayTotal=0;
            foreach ($milking as $a) {
                if ($d===0 && in_array($a->tag,['QDF-006','QDF-014'])) continue; // 2 missing today (demo alert)
                $wave=1+0.08*sin($d/6+$a->id);
                $total=max(2.5,$a->base*$wave+(mt_rand(-120,120)/100));
                $s1=round($total*0.42,2); $s2=round($total*0.33,2); $s3=round($total-$s1-$s2,2);
                if ($d===1 && $a->tag==='QDF-003') $s3=null; // incomplete demo
                MilkRecord::updateOrCreate(['animal_id'=>$a->id,'record_date'=>$date],[
                    'session1'=>$s1,'session2'=>$s2,'session3'=>$s3,'total'=>round($s1+$s2+($s3??0),2)]);
                $dayTotal+=$s1+$s2+($s3??0);
            }
            $dailyProduction[$date]=$dayTotal;
        }
        $customers=[];
        foreach ([['Rahim Uddin','01711-111111','Banani, Dhaka','household',85],
            ['Karim Store','01822-222222','Gulshan Market, Dhaka','shop',80],
            ['Dhaka Dairy Collection','01933-333333','Tejgaon, Dhaka','dairy',72],
            ['Hotel Sonargaon Kitchen','01644-444444','Kawran Bazar, Dhaka','company',90],
            ['Fatema Begum','01555-555555','Mirpur, Dhaka','household',85]] as [$name,$phone,$addr,$type,$price]) {
            $customers[]=Customer::updateOrCreate(['name'=>$name],['phone'=>$phone,'address'=>$addr,
                'type'=>$type,'status'=>'active','default_price'=>$price]);
        }
        $shares=[0.08,0.18,0.52,0.14,0.08];
        for ($d=44;$d>=1;$d--) {
            $date=now()->subDays($d)->toDateString(); $prod=$dailyProduction[$date]??0;
            foreach ($customers as $i=>$c) {
                $litres=round($prod*$shares[$i]*(0.92+mt_rand(0,10)/100),2);
                if ($litres<0.5) continue;
                $s1=round($litres*0.45,2); $s2=round($litres*0.35,2); $s3=round($litres-$s1-$s2,2);
                MilkSale::create(['customer_id'=>$c->id,'sale_date'=>$date,'session1'=>$s1,'session2'=>$s2,'session3'=>$s3,
                    'total_litres'=>$litres,'price_per_litre'=>$c->default_price,
                    'amount'=>round($litres*$c->default_price,2),'fixed_price'=>$c->type==='dairy',
                    'pickup_details'=>$c->type==='dairy'?'Collection van':'Self pickup','temperature'=>4.2,
                    'sample_id'=>'SMP-'.str_replace('-','',$date).'-'.($i+1)]);
            }
        }
        $lastMonth=now()->subMonth();
        foreach ($customers as $i=>$c) {
            $sales=MilkSale::where('customer_id',$c->id)
                ->whereBetween('sale_date',[$lastMonth->copy()->startOfMonth()->toDateString(),
                    $lastMonth->copy()->endOfMonth()->toDateString()])->get();
            if ($sales->isEmpty()) continue;
            $inv=Invoice::create(['invoice_no'=>'INV-'.$lastMonth->format('Ym').'-'.str_pad($i+1,4,'0',STR_PAD_LEFT),
                'customer_id'=>$c->id,'invoice_date'=>now()->startOfMonth()->toDateString(),
                'due_date'=>now()->startOfMonth()->addDays(7)->toDateString(),
                'period_label'=>$lastMonth->format('F Y'),'total_litres'=>$sales->sum('total_litres'),
                'total_amount'=>$sales->sum('amount')]);
            foreach ($sales as $s) $inv->items()->create(['milk_sale_id'=>$s->id,
                'description'=>'Milk sale '.$s->sale_date,'litres'=>$s->total_litres,
                'price_per_litre'=>$s->price_per_litre,'amount'=>$s->amount]);
            $ratio=[1.0,0.6,1.0,0.0,0.85][$i]??0.5;
            if ($ratio>0) Payment::create(['customer_id'=>$c->id,'invoice_id'=>$inv->id,
                'payment_date'=>now()->startOfMonth()->addDays(3)->toDateString(),
                'amount'=>round($inv->total_amount*$ratio,2),
                'method'=>['bkash','cash','bank','cash','nagad'][$i],'reference'=>'TXN'.(100000+$i*137)]);
        }
        foreach ($customers as $i=>$c) {
            $cur=MilkSale::where('customer_id',$c->id)->where('sale_date','>=',now()->startOfMonth()->toDateString())->sum('amount');
            if ($cur>0 && $i%2===0) Payment::create(['customer_id'=>$c->id,
                'payment_date'=>now()->subDays(2)->toDateString(),'amount'=>round($cur*0.5,2),
                'method'=>'bkash','reference'=>'ADV'.(2000+$i)]);
        }
        DB::table('production_targets')->updateOrInsert(['month'=>now()->format('Y-m')],
            ['target_litres'=>4200,'notes'=>'Winter season target','created_at'=>now(),'updated_at'=>now()]);
        DB::table('production_targets')->updateOrInsert(['month'=>now()->subMonth()->format('Y-m')],
            ['target_litres'=>4000,'notes'=>null,'created_at'=>now(),'updated_at'=>now()]);
        for ($d=28;$d>=0;$d-=7) DB::table('quality_records')->insert([
            'record_date'=>now()->subDays($d)->toDateString(),'fat_percent'=>round(3.7+mt_rand(0,40)/100,2),
            'protein_percent'=>round(3.1+mt_rand(0,30)/100,2),'snf_percent'=>round(8.4+mt_rand(0,40)/100,2),
            'scc'=>180000+mt_rand(0,120000),'bulk_tank_temp'=>round(3.8+mt_rand(0,15)/10,1),
            'created_at'=>now(),'updated_at'=>now()]);
        foreach ($animals as $a) {
            for ($m=3;$m>=0;$m--) {
                DB::table('body_scores')->insert(['animal_id'=>$a->id,'score_date'=>now()->subMonths($m)->toDateString(),
                    'score'=>round(2.75+mt_rand(0,50)/100,2),'scorer'=>'Farm Manager','created_at'=>now(),'updated_at'=>now()]);
                DB::table('weight_records')->insert(['animal_id'=>$a->id,'record_date'=>now()->subMonths($m)->toDateString(),
                    'weight_kg'=>($a->status==='calf'?120:420)+$a->id*4+(3-$m)*6+mt_rand(-4,4),
                    'created_at'=>now(),'updated_at'=>now()]);
            }
        }
        foreach ([['QDF-010','insemination',-150,'HF Bull HF-221',null],['QDF-010','pregnancy_check',-105,null,'pregnant'],
            ['QDF-004','calving',-25,null,'female_calf'],['QDF-011','dry_off',-40,null,null],
            ['QDF-003','heat',-3,null,null],['QDF-007','insemination',-20,'Sahiwal SW-104',null]] as [$tag,$type,$daysAgo,$sire,$result]) {
            $date=now()->addDays($daysAgo);
            DB::table('breeding_records')->insert(['animal_id'=>$animals[$tag]->id,'event_type'=>$type,
                'event_date'=>$date->toDateString(),'sire'=>$sire,'result'=>$result,
                'expected_calving_date'=>$type==='insemination'? $date->copy()->addDays(283)->toDateString():null,
                'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ([['QDF-001','vaccination','FMD Vaccine','Raksha FMD','2 ml','Dr. Hasan',0,150,-20],
            ['QDF-002','vaccination','FMD Vaccine','Raksha FMD','2 ml','Dr. Hasan',0,4,-20],
            ['QDF-005','deworming','Deworming','Albendazole','60 ml','Farm Manager',3,60,-20],
            ['QDF-008','mastitis','Mastitis Treatment','Ceftriaxone','10 ml','Dr. Hasan',4,21,-1],
            ['QDF-009','vaccination','HS Vaccine','HS Vaccine','5 ml','Dr. Hasan',0,90,-20],
            ['QDF-003','treatment','Fever Treatment','Paracetamol Vet','20 ml','Dr. Hasan',2,30,-20]]
            as [$tag,$type,$title,$med,$dose,$vet,$wd,$dueIn,$recAgo]) {
            DB::table('health_records')->insert(['animal_id'=>$animals[$tag]->id,'record_type'=>$type,
                'record_date'=>now()->addDays($recAgo)->toDateString(),'title'=>$title,'medicine'=>$med,
                'dosage'=>$dose,'vet'=>$vet,'withdrawal_days'=>$wd,
                'next_due_date'=>now()->addDays($dueIn)->toDateString(),'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ([['Napier Grass','Plot 1',120,-70,20,null,8500,'growing'],
            ['Maize (Silage)','Plot 2',200,-95,-5,8200,32000,'harvested'],
            ['German Grass','Plot 3',80,-30,45,null,5200,'growing']] as [$n,$p,$area,$sow,$harv,$yield,$cost,$st]) {
            DB::table('crops')->insert(['name'=>$n,'plot'=>$p,'area_decimal'=>$area,
                'sowing_date'=>now()->addDays($sow)->toDateString(),'expected_harvest'=>now()->addDays($harv)->toDateString(),
                'harvest_date'=>$st==='harvested'? now()->addDays($harv)->toDateString():null,
                'yield_kg'=>$yield,'cost'=>$cost,'status'=>$st,'created_at'=>now(),'updated_at'=>now()]);
        }
        foreach ([[-2,'expense','Feed',45000,'Concentrate feed purchase'],[-5,'expense','Labour',28000,'Staff salary'],
            [-8,'expense','Medicine',6500,'Vet medicines'],[-12,'income','Animal Sale',95000,'Sold one bull calf'],
            [-15,'expense','Electricity',8200,'Monthly bill'],[-20,'expense','Transport',5400,'Milk delivery fuel'],
            [-1,'expense','Feed',18500,'Silage purchase']] as [$d,$type,$cat,$amt,$desc]) {
            DB::table('finances')->insert(['entry_date'=>now()->addDays($d)->toDateString(),'type'=>$type,
                'category'=>$cat,'amount'=>$amt,'description'=>$desc,'payment_method'=>'cash',
                'created_at'=>now(),'updated_at'=>now()]);
        }
        $feedIds=[];
        foreach ([['Concentrate Feed','kg',850,200,58],['Napier Grass','kg',2400,500,6],
            ['Maize Silage','kg',3200,800,9],['Rice Straw','bundle',140,50,180],
            ['Mineral Mixture','kg',18,25,145],['Molasses','litre',60,20,70]] as [$n,$u,$stock,$reorder,$cost]) {
            $feedIds[$n]=DB::table('feed_items')->insertGetId(['name'=>$n,'unit'=>$u,'stock_qty'=>$stock,
                'reorder_level'=>$reorder,'cost_per_unit'=>$cost,'created_at'=>now(),'updated_at'=>now()]);
        }
        DB::table('feed_transactions')->insert([
            ['feed_item_id'=>$feedIds['Concentrate Feed'],'tx_date'=>now()->subDays(2)->toDateString(),'type'=>'in','qty'=>500,'cost'=>29000,'reference'=>'Supplier invoice','created_at'=>now(),'updated_at'=>now()],
            ['feed_item_id'=>$feedIds['Napier Grass'],'tx_date'=>now()->subDay()->toDateString(),'type'=>'out','qty'=>320,'cost'=>null,'reference'=>'Daily feeding','created_at'=>now(),'updated_at'=>now()]]);
        foreach ([['Milking','Concentrate Feed',4.5],['Milking','Napier Grass',18],['Milking','Maize Silage',12],
            ['Dry/Pregnant','Rice Straw',4],['Calf','Concentrate Feed',1.5]] as [$group,$feed,$qty]) {
            DB::table('feed_rations')->insert(['group_name'=>$group,'feed_item_id'=>$feedIds[$feed],
                'qty_per_day'=>$qty,'start_date'=>now()->subDays(30)->toDateString(),'created_at'=>now(),'updated_at'=>now()]);
        }
        $invIds=[];
        foreach ([['Milk Cans 40L','Equipment','pcs',12,4,4500],['Milking Machine Liners','Equipment','pcs',3,6,850],
            ['Detergent','Cleaning','litre',25,10,220],['Disposable Gloves','Cleaning','box',8,5,650],
            ['Syringes 10ml','Medicine','pcs',60,30,25]] as [$n,$cat,$u,$stock,$reorder,$cost]) {
            $invIds[$n]=DB::table('inventory_items')->insertGetId(['name'=>$n,'category'=>$cat,'unit'=>$u,
                'stock_qty'=>$stock,'reorder_level'=>$reorder,'unit_cost'=>$cost,'created_at'=>now(),'updated_at'=>now()]);
        }
        DB::table('inventory_transactions')->insert([
            ['inventory_item_id'=>$invIds['Detergent'],'tx_date'=>now()->subDays(3)->toDateString(),'type'=>'out','qty'=>2,'reference'=>'Shed cleaning','created_at'=>now(),'updated_at'=>now()],
            ['inventory_item_id'=>$invIds['Syringes 10ml'],'tx_date'=>now()->subDays(6)->toDateString(),'type'=>'in','qty'=>50,'reference'=>'Pharmacy purchase','created_at'=>now(),'updated_at'=>now()]]);
    }
}
