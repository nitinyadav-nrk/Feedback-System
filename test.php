<?php

$url = "http://ruce.ac.in"; // Replace with the actual website URL
$numHits =5;

for ($i = 0; $i < $numHits; $i++) {
  // Use cURL to fetch the website content
  echo $i;
  $ch = curl_init($url);
  curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
  curl_exec($ch);
  curl_close($ch);

  // Optional: Add a delay between hits (in seconds)
  sleep(1);
}

echo "Successfully hit the website $numHits times.";

?>