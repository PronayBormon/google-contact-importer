<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Google_Client;
use Google_Service_PeopleService;


class GoogleContactController extends Controller
{
    public function redirectToGoogle()
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));
        $client->addScope(Google_Service_PeopleService::CONTACTS_READONLY);
        $client->setAccessType('offline');
        $client->setPrompt('consent');

        return redirect($client->createAuthUrl());
    }

    public function handleGoogleCallback(Request $request)
    {
        $client = new Google_Client();
        $client->setClientId(env('GOOGLE_CLIENT_ID'));
        $client->setClientSecret(env('GOOGLE_CLIENT_SECRET'));
        $client->setRedirectUri(env('GOOGLE_REDIRECT_URI'));

        $token = $client->fetchAccessTokenWithAuthCode($request->code);

        $client->setAccessToken($token);

        $service = new Google_Service_PeopleService($client);

        $results = $service->people_connections->listPeopleConnections(
            'people/me',
            [
                'pageSize' => 100,
                'personFields' => 'names,emailAddresses,phoneNumbers'
            ]
        );

        $contacts = [];
        foreach ($results->getConnections() as $person) {
            $name = $person->getNames()[0]->getDisplayName() ?? '';
            $email = $person->getEmailAddresses()[0]->getValue() ?? '';
            $phone = $person->getPhoneNumbers()[0]->getValue() ?? '';

            $contacts[] = [
                'name' => $name,
                'email' => $email,
                'phone' => $phone,
            ];
        }
        // dd($contacts);
        return view('contacts.index', compact('contacts'));
        // return response()->json($contacts);
    }
}
