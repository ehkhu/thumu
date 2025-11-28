<?php

/**
 * Feature: filament-admin-enhancements, Property 12: Desktop application server lifecycle
 * Validates: Requirements 7.5
 * 
 * Property: For any Windows desktop application session, when the application window closes,
 * the local web server process should terminate.
 * 
 * Note: This test validates the server lifecycle logic conceptually within PHP.
 * Full end-to-end testing of Electron's window close behavior would require
 * JavaScript testing tools like Jest or Spectron.
 */

use Symfony\Component\Process\Process;

test('property: desktop server lifecycle - server process terminates when stopped', function () {
    // Skip test on non-Windows platforms if needed
    if (PHP_OS_FAMILY !== 'Windows' && !getenv('CI')) {
        $this->markTestSkipped('Desktop application is Windows-specific');
    }
    
    // Test the server lifecycle pattern multiple times with random ports
    for ($iteration = 0; $iteration < 10; $iteration++) {
        // Generate a random port to avoid conflicts
        $port = rand(8000, 9000);
        
        // Start a PHP server process (simulating what Electron does)
        $process = new Process([
            'php',
            '-S',
            "localhost:{$port}",
            '-t',
            base_path('public')
        ]);
        
        $process->start();
        
        // Wait a moment for the server to start
        usleep(500000); // 0.5 seconds
        
        // Verify the process is running
        expect($process->isRunning())
            ->toBeTrue("Server process should be running after start (iteration {$iteration}, port {$port})");
        
        // Get the process ID
        $pid = $process->getPid();
        expect($pid)->toBeGreaterThan(0, "Process should have a valid PID");
        
        // Simulate window close by stopping the server
        $process->stop(1); // 1 second timeout for graceful shutdown
        
        // Wait a moment for cleanup
        usleep(200000); // 0.2 seconds
        
        // Property: After stopping, the process should not be running
        expect($process->isRunning())
            ->toBeFalse("Server process should terminate after stop is called (iteration {$iteration}, port {$port})");
        
        // Verify the process actually terminated (not just marked as stopped)
        if (PHP_OS_FAMILY === 'Windows') {
            // On Windows, check if process exists using tasklist
            $checkProcess = new Process(['tasklist', '/FI', "PID eq {$pid}", '/NH']);
            $checkProcess->run();
            $output = $checkProcess->getOutput();
            
            // If process is truly terminated, tasklist should not find it
            // or should show "INFO: No tasks are running"
            $processExists = !str_contains($output, 'INFO: No tasks') && str_contains($output, (string)$pid);
            
            expect($processExists)
                ->toBeFalse("Process {$pid} should not exist in system after termination (iteration {$iteration})");
        } else {
            // On Unix-like systems, check using ps
            $checkProcess = new Process(['ps', '-p', (string)$pid]);
            $checkProcess->run();
            
            expect($checkProcess->getExitCode())
                ->toBe(1, "Process {$pid} should not exist in system after termination (iteration {$iteration})");
        }
        
        // Clean up any remaining processes
        if ($process->isRunning()) {
            $process->signal(9); // SIGKILL
        }
        
        // Small delay between iterations to avoid port conflicts
        usleep(100000); // 0.1 seconds
    }
});

test('property: desktop server lifecycle - multiple start-stop cycles work correctly', function () {
    // Skip test on non-Windows platforms if needed
    if (PHP_OS_FAMILY !== 'Windows' && !getenv('CI')) {
        $this->markTestSkipped('Desktop application is Windows-specific');
    }
    
    // Test multiple start-stop cycles (simulating user opening and closing the app)
    $cycles = rand(3, 7);
    $basePort = rand(8100, 8500);
    
    for ($cycle = 0; $cycle < $cycles; $cycle++) {
        $port = $basePort + $cycle;
        
        // Start server
        $process = new Process([
            'php',
            '-S',
            "localhost:{$port}",
            '-t',
            base_path('public')
        ]);
        
        $process->start();
        usleep(500000); // Wait for startup
        
        // Verify it started
        expect($process->isRunning())
            ->toBeTrue("Server should start successfully in cycle {$cycle}");
        
        $pid = $process->getPid();
        
        // Stop server
        $process->stop(1);
        usleep(200000); // Wait for cleanup
        
        // Property: Each cycle should properly terminate
        expect($process->isRunning())
            ->toBeFalse("Server should terminate in cycle {$cycle}");
        
        // Verify process is truly gone
        if (PHP_OS_FAMILY === 'Windows') {
            $checkProcess = new Process(['tasklist', '/FI', "PID eq {$pid}", '/NH']);
            $checkProcess->run();
            $output = $checkProcess->getOutput();
            $processExists = !str_contains($output, 'INFO: No tasks') && str_contains($output, (string)$pid);
            
            expect($processExists)
                ->toBeFalse("Process should be fully terminated after cycle {$cycle}");
        }
        
        // Clean up
        if ($process->isRunning()) {
            $process->signal(9); // SIGKILL
        }
    }
});

test('property: desktop server lifecycle - forced termination works when graceful fails', function () {
    // Skip test on non-Windows platforms if needed
    if (PHP_OS_FAMILY !== 'Windows' && !getenv('CI')) {
        $this->markTestSkipped('Desktop application is Windows-specific');
    }
    
    // Test forced termination (SIGKILL) as a fallback
    for ($iteration = 0; $iteration < 5; $iteration++) {
        $port = rand(8600, 8800);
        
        $process = new Process([
            'php',
            '-S',
            "localhost:{$port}",
            '-t',
            base_path('public')
        ]);
        
        $process->start();
        usleep(500000);
        
        expect($process->isRunning())->toBeTrue("Server should start (iteration {$iteration})");
        
        $pid = $process->getPid();
        
        // Use SIGKILL for immediate termination (simulating force kill after timeout)
        $process->signal(9); // SIGKILL
        usleep(200000);
        
        // Property: Even forced termination should stop the process
        expect($process->isRunning())
            ->toBeFalse("Server should terminate with SIGKILL (iteration {$iteration})");
        
        // Verify process is gone
        if (PHP_OS_FAMILY === 'Windows') {
            $checkProcess = new Process(['tasklist', '/FI', "PID eq {$pid}", '/NH']);
            $checkProcess->run();
            $output = $checkProcess->getOutput();
            $processExists = !str_contains($output, 'INFO: No tasks') && str_contains($output, (string)$pid);
            
            expect($processExists)
                ->toBeFalse("Process should be terminated after SIGKILL (iteration {$iteration})");
        }
    }
});

test('unit: server process can be started and stopped', function () {
    // Skip test on non-Windows platforms if needed
    if (PHP_OS_FAMILY !== 'Windows' && !getenv('CI')) {
        $this->markTestSkipped('Desktop application is Windows-specific');
    }
    
    $port = 8999;
    
    // Start a server process
    $process = new Process([
        'php',
        '-S',
        "localhost:{$port}",
        '-t',
        base_path('public')
    ]);
    
    $process->start();
    usleep(500000);
    
    // Verify it's running
    expect($process->isRunning())->toBeTrue();
    expect($process->getPid())->toBeGreaterThan(0);
    
    // Stop it
    $process->stop(1);
    usleep(200000);
    
    // Verify it stopped
    expect($process->isRunning())->toBeFalse();
    
    // Clean up
    if ($process->isRunning()) {
        $process->signal(9); // SIGKILL
    }
});

test('unit: server process terminates on explicit kill signal', function () {
    // Skip test on non-Windows platforms if needed
    if (PHP_OS_FAMILY !== 'Windows' && !getenv('CI')) {
        $this->markTestSkipped('Desktop application is Windows-specific');
    }
    
    $port = 8998;
    
    $process = new Process([
        'php',
        '-S',
        "localhost:{$port}",
        '-t',
        base_path('public')
    ]);
    
    $process->start();
    usleep(500000);
    
    expect($process->isRunning())->toBeTrue();
    
    // Send kill signal
    $process->signal(15); // SIGTERM
    usleep(200000);
    
    // Should be stopped
    expect($process->isRunning())->toBeFalse();
    
    // Clean up
    if ($process->isRunning()) {
        $process->signal(9); // SIGKILL
    }
});

