<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\Photo;
use App\Models\Quesions;
use App\Models\Quizz;
use App\Models\Track;
use App\Models\User;
use App\Models\Video;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        /*DB::table('users')->insert([
            'username' => 'admin',
            'firstname' => 'Admin',
            'lastname' => 'Admin',
            'email' => 'admin@argon.com',
            'password' => bcrypt('secret')
        ]);*/

        $users= User::factory(10)->create();
       /* $tracks=Track::factory(10)->create();

        foreach($users as $us)
        {
            $track_id=[];
            $track_id[]=Track::all()->random()->id;
            $track_id[]=Track::all()->random()->id;
              
            $us->tracks()->sync($track_id);

        }*/

        
         $Course= Course::factory(10)->create();

        foreach($users as $us)
        {
            $Course_id=[];
            $Course_id[]=Course::all()->random()->id;
            $Course_id[]=Course::all()->random()->id;
            $Course_id[]=Course::all()->random()->id;
              
            $us->Course()->sync($Course_id);

        }

      /*  $Quizz=Quizz::factory(10)->create();
        
        foreach($users as $us)
        {
            $Quizz_id=[];
            $Quizz_id[]=Quizz::all()->random()->id;
            $Quizz_id[]=Quizz::all()->random()->id;
            $Quizz_id[]=Quizz::all()->random()->id;

              
            $us->Quizzs()->sync($Quizz_id);

        }*/
        // Photo::factory(10)->create();
        //Quesions::factory(10)->create();
        // Video::factory(10)->create();
         
        }
}
