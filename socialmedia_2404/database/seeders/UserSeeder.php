<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Post;
use App\Models\Like;
use App\Models\Comment;
use App\Models\Follow;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Creating users
        $user1 = User::create([
            'name' => 'admin',
            'email' => 'admin@cb.com',
            'role' => 'admin',
            'email_verified_at' => now(),
            'birthdate' => '1990-05-10',
            'biography' => 'He is admin',
            'password' => Hash::make('password'),
        ]);

        $user2 = User::create([
            'name' => 'Almir',
            'email' => 'almir@example.com',
            'role' => 'user',
            'birthdate' => '1985-08-25',
            'biography' => 'BioAlmir',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user3 = User::create([
            'name' => 'Sandrino',
            'email' => 'sandrino@example.com',
            'role' => 'user',
            'birthdate' => '1992-03-11',
            'biography' => 'BioSandrino',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user4 = User::create([
            'name' => 'Basti',
            'email' => 'basti@example.com',
            'role' => 'user',
            'birthdate' => '1989-05-14',
            'biography' => 'BioBasti',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user5 = User::create([
            'name' => 'Daniel',
            'email' => 'daniel@example.com',
            'role' => 'user',
            'birthdate' => '1995-08-25',
            'biography' => 'BioDaniel',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user6 = User::create([
            'name' => 'Selina',
            'email' => 'selina@example.com',
            'role' => 'user',
            'birthdate' => '1993-11-05',
            'biography' => 'BioSelina',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user7 = User::create([
            'name' => 'Aida',
            'email' => 'aida@example.com',
            'role' => 'user',
            'birthdate' => '1997-12-30',
            'biography' => 'BioAida',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user8 = User::create([
            'name' => 'Felix',
            'email' => 'felix@example.com',
            'role' => 'user',
            'birthdate' => '1994-06-15',
            'biography' => 'BioFelix',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user9 = User::create([
            'name' => 'Dominik',
            'email' => 'dominik@example.com',
            'role' => 'user',
            'birthdate' => '1990-07-21',
            'biography' => 'BioDominik',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user10 = User::create([
            'name' => 'Robert',
            'email' => 'robert@example.com',
            'role' => 'user',
            'birthdate' => '1992-02-11',
            'biography' => 'BioRobert',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $user11 = User::create([
            'name' => 'Brani',
            'email' => 'brani@example.com',
            'role' => 'user',
            'birthdate' => '1996-09-05',
            'biography' => 'BioBrani',
            'email_verified_at' => now(),
            'password' => Hash::make('password'),
        ]);

        $post1 = Post::create([
            'user_id' => $user1->id,
            'text' => 'Just pushed some code live... pray for me! #ProductionReady #IDidNotTest',
        ]);


        $post2 = Post::create([
            'user_id' => $user2->id,
            'text' => 'Just found the bug I’ve been chasing for 3 days. Now I’m scared to push the code. 😂 #DebuggingNightmare',
        ]);

        $post3 = Post::create([
            'user_id' => $user3->id,
            'text' => 'When you realize your code was running fine all along, but you’ve been testing it wrong. 🤦‍♂️ #ClassicDevMistakes',
        ]);

        $post4 = Post::create([
            'user_id' => $user4->id,
            'text' => 'Refactored the whole codebase, still working on “Hello, World!”… #RefactorFail',
        ]);

        $post5 = Post::create([
            'user_id' => $user5->id,
            'text' => 'Why does my code break only when I take a break to get coffee? ☕ #CoincidenceOrCurse',
        ]);

        $post6 = Post::create([
            'user_id' => $user6->id,
            'text' => 'I swear, every time I try to deploy, the servers go on strike. #DeploymentProblems',
        ]);

        $post7 = Post::create([
            'user_id' => $user7->id,
            'text' => 'Trying to explain my code to non-developers is like trying to teach a cat to fetch. 😸 #CodeStruggles',
        ]);

        $post8 = Post::create([
            'user_id' => $user8->id,
            'text' => 'Said I’d get some work done today… instead, I just found 5 new bugs. #DevLife',
        ]);

        $post9 = Post::create([
            'user_id' => $user9->id,
            'text' => 'Why does everything I touch break? 😂 #CodeDoom',
        ]);

        $post10 = Post::create([
            'user_id' => $user10->id,
            'text' => 'Me: *writes elegant, clean code*… Also me: *spends 4 hours debugging it* #Irony',
        ]);

        $post11 = Post::create([
            'user_id' => $user11->id, 
            'text' => 'I wrote PHP so clean, even my error logs are empty. 🧼👨‍💻 #CodePerfection #NoBugsNoProblems'
        ]);
        

        Comment::create(['user_id' => $user2->id, 'post_id' => $post11->id, 'content' => 'Is this code or a magic trick? Because I’m pretty sure your bugs just disappeared. 🎩✨ #CodePerfectionFail']);
        Comment::create(['user_id' => $user3->id, 'post_id' => $post11->id, 'content' => 'Your code is so clean, I’m starting to believe it has its own health insurance plan. 😂 #CodeWithBenefits']);
        Comment::create(['user_id' => $user4->id, 'post_id' => $post11->id, 'content' => 'This code is so pure, even `eval()` would blush. 😂 #EvalFreeZone']);
        Comment::create(['user_id' => $user5->id, 'post_id' => $post11->id, 'content' => 'Your code is so spotless, it’s probably causing a shortage of cleaning supplies. 🧹😂 #TooCleanForThisWorld']);
        Comment::create(['user_id' => $user6->id, 'post_id' => $post11->id, 'content' => 'Your code is so perfect, even your database would commit to it. 🗣️😂 #DatabaseGoals']);
        Comment::create(['user_id' => $user7->id, 'post_id' => $post11->id, 'content' => 'Your code is so polished, even your comments are self-aware. 😂 #MetaComments']);
        Comment::create(['user_id' => $user8->id, 'post_id' => $post11->id, 'content' => 'I swear, your code is so clean it could be the default template for Laravel. 😂 #CodeWithFramework']);
        Comment::create(['user_id' => $user9->id, 'post_id' => $post11->id, 'content' => 'If your code were any cleaner, I’d mistake it for a new Laravel feature. 😂 #CleanCodeUpgrade']);
        Comment::create(['user_id' => $user10->id, 'post_id' => $post11->id, 'content' => 'Your code is so clean, even your `composer.json` file is jealous. 😂 #CleanDependency']);
        

        Comment::create(['user_id' => $user11->id, 'post_id' => $post2->id, 'content' => 'I thought this was a bug, but no, it’s just your coding style. 😂 #DebuggingJokes']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post3->id, 'content' => 'Sounds like your testing method is a feature, not a bug. 😂 #TestLikeAPro']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post4->id, 'content' => 'I think you refactored your code into a black hole. 😂 #RefactorFail']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post5->id, 'content' => 'Your code has coffee dependency issues. ☕ #CodeAddiction']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post6->id, 'content' => 'Seems like your servers are protesting against your code. 😂 #ServerStrike']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post7->id, 'content' => 'Your code doesn’t fetch; it’s just lost in the world. 😂 #CatCode']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post8->id, 'content' => 'I swear your code is like a bug magnet. 🐞 #BugLife']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post9->id, 'content' => 'It looks like you broke everything with that code. #BrokenCode']);
        Comment::create(['user_id' => $user11->id, 'post_id' => $post10->id, 'content' => 'Looks like your code is the only thing that needs debugging… and the coffee. 😂 #IronyIsReal']);

        Follow::create(['follower_id' => $user2->id, 'followed_id' => $user3->id]);
        Follow::create(['follower_id' => $user2->id, 'followed_id' => $user5->id]);
        Follow::create(['follower_id' => $user2->id, 'followed_id' => $user8->id]);

        Follow::create(['follower_id' => $user3->id, 'followed_id' => $user6->id]);
        Follow::create(['follower_id' => $user3->id, 'followed_id' => $user9->id]);

        Follow::create(['follower_id' => $user4->id, 'followed_id' => $user2->id]);
        Follow::create(['follower_id' => $user4->id, 'followed_id' => $user7->id]);

        Follow::create(['follower_id' => $user5->id, 'followed_id' => $user4->id]);
        Follow::create(['follower_id' => $user5->id, 'followed_id' => $user10->id]);

        Follow::create(['follower_id' => $user6->id, 'followed_id' => $user7->id]);
        Follow::create(['follower_id' => $user6->id, 'followed_id' => $user10->id]);

        Follow::create(['follower_id' => $user7->id, 'followed_id' => $user8->id]);
        Follow::create(['follower_id' => $user7->id, 'followed_id' => $user9->id]);

        Follow::create(['follower_id' => $user8->id, 'followed_id' => $user2->id]);
        Follow::create(['follower_id' => $user8->id, 'followed_id' => $user6->id]);

        Follow::create(['follower_id' => $user9->id, 'followed_id' => $user4->id]);
        Follow::create(['follower_id' => $user9->id, 'followed_id' => $user5->id]);

        Follow::create(['follower_id' => $user10->id, 'followed_id' => $user3->id]);
        Follow::create(['follower_id' => $user10->id, 'followed_id' => $user7->id]);

        Follow::create(['follower_id' => $user11->id, 'followed_id' => $user2->id]);
        Follow::create(['follower_id' => $user11->id, 'followed_id' => $user5->id]);
        Follow::create(['follower_id' => $user11->id, 'followed_id' => $user8->id]);
        Follow::create(['follower_id' => $user11->id, 'followed_id' => $user9->id]);
    }
}
