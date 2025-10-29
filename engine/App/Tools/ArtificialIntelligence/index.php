<?php 

require '../../../vendor/autoload.php';


// // Configurações
// $apiKey = 'AIzaSyA3uqcUwOgdk5Bmz2g-CajI6gfIjpy3sBY';

// $serviceAccountJsonPath = '/Users/rodrigowerlin/Sites/sequenceweb-backend/App/Tools/ArtificialIntelligence/credential.json'; // Caminho para o arquivo JSON da chave de serviço


// Configurações
$clientId = '743506228680-5aq8hv25af56habpab79gna3stcc1s6s.apps.googleusercontent.com';
$clientSecret = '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';
$tokenUrl = 'https://oauth2.googleapis.com/token';
$redirectUri = 'http://localhost/sequenceweb-backend/App/Tools/ArtificialIntelligence/index.php';


use DocumentAIClient\Authentication;
use DocumentAIClient\DocumentAIClient;

$provider = new Authentication([
    'clientId'     => $clientId,
    'clientSecret' => $clientSecret,
    'redirectUri'  => $redirectUri,
    'scopes'=> ["https://www.googleapis.com/auth/cloud-platform",""]
    //'hostedDomain' => 'localhost.dev', // optional; used to restrict access to users on your G Suite/Google Apps for Business accounts
]);

//unlink($_SESSION['token']);

//$_SESSION['token'] = null;

//googleDocumentRefreshToken
$token_param = (new Lojas())->getValParameter("googleDocumentRefreshToken");

//if ($convert_lead == 'S') {


$this->setValParameter("googleDocumentRefreshToken", "1234");

dd(123);

if(isset($_SESSION['token']) && $_SESSION['token'] != NULL){

    $token = unserialize($_SESSION['token']);

    //dd($token);

    if($token->getExpires() < time()){


        $_SESSION['token'] = serialize($token->getRefreshToken());

        dd("Expirou");

    }

    try {
        //code...


        $projectId = 'teste-document-ai-444512';
        $location = 'us'; // ex: us
        $processorId = '67f5c0001db9ab26';
        $credentialsPath = '/Users/rodrigowerlin/Sites/sequenceweb-backend/App/Tools/ArtificialIntelligence/credential.json';
        $filePath = '/Users/rodrigowerlin/Sites/sequenceweb-backend/App/Tools/ArtificialIntelligence/cnh.jpeg';


        (new DocumentAIClient($projectId, $location, $processorId, $credentialsPath, $token->getToken()))->processDocument($filePath);


    } catch (\Throwable $th) {
        die($th->getMessage());
    }
    

    die();
}




if (!empty($_GET['error'])) {

    // Got an error, probably user denied access
    exit('Got error: ' . htmlspecialchars($_GET['error'], ENT_QUOTES, 'UTF-8'));

} elseif (empty($_GET['code'])) {

    // If we don't have an authorization code then get one
    $authUrl = $provider->getAuthorizationUrl();
    $_SESSION['oauth2state'] = $provider->getState();
    header('Location: ' . $authUrl);
    exit;

} elseif (empty($_GET['state']) || ($_GET['state'] !== $_SESSION['oauth2state'])) {

    // State is invalid, possible CSRF attack in progress
    unset($_SESSION['oauth2state']);
    exit('Invalid state');

} else {


    // Optional: Now you have a token you can look up a users profile data
    try {

        // Try to get an access token (using the authorization code grant)
        $token = $provider->getAccessToken('authorization_code', [
            'code' => $_GET['code']
        ]);


        // We got an access token, let's now get the owner details
        $ownerDetails = $provider->getResourceOwner($token);

        // Use these details to create a new profile
        printf('Hello %s!', $ownerDetails->getFirstName());

        $_SESSION['token'] = serialize($token);

    } catch (IdentityProviderException $e) {

        // Failed to get user details
        exit('Something went wrong: ' . $e->getMessage());

    } catch (Exception $e) {

        // Failed to get user details
        exit('Something went wrong: ' . $e->getMessage());

    }

    

    // Use this to interact with an API on the users behalf
    //echo $token->getToken();

    // Use this to get a new access token if the old one expires
    //echo $token->getRefreshToken();

    // Unix timestamp at which the access token expires
    //echo $token->getExpires()
}
