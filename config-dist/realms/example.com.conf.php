<?php declare( strict_types=1 );

/*
 * This file is part of letswifi; a system for easy 802.1x device enrollment
 *
 * SPDX-License-Identifier: BSD-3-Clause
 */

return [
	// The short name of the realm; multi-language,
	// at least one language must be provided.
	// Will be used as title in choice menus, profile installation, etc.
	// REQUIRED: Array language => name
	'display_name' => [
		'en-GB' => 'Example',
		'nl-NL' => 'Voorbeeld',
	],

	// Longer descriptive name of the realm; multi-language.
	// at least one language must be provided.
	// Will be used as title in choice menus, profile installation, etc.
	// OPTIONAL: Array language => name
	'description' => [
		'en-GB' => 'The example realm',
		'nl-NL' => 'De voorbeeldrealm',
	],

	// Administrators for this realm
	// OPTIONAL: Array userId
	'admins' => [
		// 'userid1',
		// 'userid2',
	],

	// The client requires that the RADIUS server presents a certificate
	// containing at least one of these server names.
	// For old Android versions that don't support multiple server names,
	// the longest common suffix is used instead;
	// because of this it is recommend to keep all server names within the same domain.
	// REQUIRED: Array, list of server names, at least one
	'server_names' => ['radius.example.com'],

	// OPTIONAL: 'random' (default) or 'user_id' for the certificate common name.
	// Use only trusted, unique user IDs (ASCII username or username@domain, up to 64 bytes).
	// The user ID may be visible to visited networks, including as the outer identity.
	// 'certificate_cn' => 'user_id',
	// Use 'saml_attribute' with the SimpleSAMLphp certificateCnAttribute setting.

	// Signing certificate authority
	// This CA must have both certificate and private key available
	// REQUIRED: String, name of the signer CA
	'signer' => 'CN=example.com Let\'s Wi-Fi CA',

	// Trusted certificate authorities
	// This can be more than one; server certificate must be signed by one CA
	// Private key does not need to be present, but then the RADIUS server
	// must be provisioned another way, such as through an ACME provider
	// REQUIRED: Array, list of trusted CAs
	'trust' => [
		'C=US, O=Internet Security Research Group, CN=ISRG Root X1',
		'CN=example.com Let\'s Wi-Fi CA',
	],

	// When signing the client certificate credential,
	// set the validity this many days in the future
	// REQUIRED: Integer, number of days of validity
	'validity' => 365,

	// Contact information for this realm
	// When the user has selected a realm and downloads a profile file,
	// this contact information may be present in the file.
	// When using an app, it may show this information prior to connecting,
	// and when re-launching the app after the profile has been configured.
	// OPTIONAL: String, ID of contact, references contact in configuration
	'contact' => 'example.com',

	// List of Wi-Fi networks to configure on the clients
	// These can be SSID and HS20 networks.
	// Currently there is no way to let users opt-in or opt-out from networks,
	// you may use different realms for this if it is desireable.
	// The names of the networks must match the network ID in this configuration
	// REQUIRED: Array, list of network IDs
	'networks' => ['eduroam'],

	// Logo for the realm
	// This will be displayed prominent in the apps
	// If no logo is to be set, omit this whole entry
	// OPTIONAL: Array with data: string and content_type: string
	// 'logo' => [
	// 	The contents of the image file; it's recommended to instead use
	// 	data#file and refer to a file instead
	// 	REQUIRED: String
	// 	'data#file' => 'logo.png',

	// 	Content type, also known as MIME type; typically image/{png,jpeg},
	// 	but image/svg+xml is also possible. Automatically detected
	// 	from the file extension if you use data#file
	// 	OPTIONAL: String
	// 	'content_type' => null,
	// ],

	// Extra properties, use to tweak certain features
	// All these properties are optional strings

	// Override the PayloadIdentifier for mobileconfig files
	// Use this if you used a different identifier earlier,
	// and you'd like new mobileconfig files to override the old ones.
	// The PayloadUUID is calculated as sha1 hash of the PayloadIdentifier.
	// OPTIONAL: String
	// 'mobileconfig_identifier' => 'com.example',

	// Override the PayloadDisplayName for mobileconfig files
	// Use this if using the realm display_name would be confusing for the user.
	// This name is displayed in the System Settings app, under Device Management.
	// OPTIONAL: String
	// 'mobileconfig_display_name' => "Let's Wi-Fi",
];
