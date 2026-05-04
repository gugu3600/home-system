<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

use function PHPUnit\Framework\fileExists;

#[Signature('make:repository {name}')]
#[Description('Create Repository Successfully')]
class RepositoryCommand extends Command
{
    /**
     * Execute the console command.
     */

    // protected $signature = 'make:repository {name}';
    public function handle()
    {
        $name = $this->argument("name");

        $parts = explode("/",$name);
        $className = array_pop($parts);
        $subPath = implode("/",$parts);

        $folder = app_path("Repositories" . ($subPath ? "/$subPath" : ""));

        $namespace = "App\Repositories" . ($subPath ? "\\" . str_replace('/', '\\', $subPath) : "");

        $interfaceName = $className."Interface";

        if(!file_exists($folder)){

            mkdir($folder,0755,true);
        }

        $interfaceContent = "<?php\n\nnamespace {$namespace};\n\nInterface {$interfaceName}\n{\n}";
        $fileContent = "<?php\n\nnamespace {$namespace};\n\nclass $className implements $interfaceName\n{\n}";

        $filePath = "{$folder}/{$className}.php";
        $interfacePath = "{$folder}/{$interfaceName}.php";

        if(file_exists($filePath)){
            $this->error("Repository Already Exists");
            return ; 
        }

        file_put_contents($interfacePath,$interfaceContent);
        file_put_contents($filePath,$fileContent);

        return $this->info("Repository $name is created successfully");
    }
}
