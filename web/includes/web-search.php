<?php
require_once __DIR__.'/config.php';
function searchSerper($query,$num_results=10):array{return [];}
function searchDuckDuckGo($query,$num_results=10):array{return [];}
function fetchPageContent($url,$max_length=5000):string{return '';}
function searchCompanyInfo($company_identifier,$search_queries=[]):array{return [];}
function formatSearchResultsForPrompt($search_results):string{return '';}
function getSearchQueriesForPromptType($input_value,$prompt_number):array{return [];}
function searchSpecializedSources($inn_or_name):array{return [];}
