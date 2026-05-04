<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('make:service {name}')]
#[Description('Command description')]
class ServiceCommand extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $name = $this->argument("name");

        $parts = explode("/",$name);
        $className = array_pop($parts);
        $subPath = implode("/",$parts);

        $folder = app_path("Services" . ($subPath ? "/$subPath" : "" ));

        if(!file_exists($folder)){
            mkdir($folder,0755,true);
        }

        $namespace = "App\Services" . ($subPath ? "\\" . str_replace('/', '\\', $subPath) : "");

        $fileContent = "<?php\n\nnamespace {$namespace};\n\nclass $className{\n\n}";

        $filePath = "{$folder}/{$className}.php";

        if(file_exists($filePath)){
            $this->error("$className already exist");
            return false;
        }

        file_put_contents($filePath,$fileContent);
        return $this->info("Console Command {[$filePath]} created successfully");
    }
}
