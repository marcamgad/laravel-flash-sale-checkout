protected function schedule(Schedule $schedule) {
    $schedule->job(new ReleaseExpiredHolds)->everyMinute();
}
