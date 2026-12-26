# Migrating from php-mqtt/client 2.x to 3.x

Version 3 requires PHP 8.1 or later. You can keep using MQTT 3 with your existing broker.
Check the [Laravel wrapper requirements](#laravel-wrapper) before upgrading an application that uses the wrapper.

## Update imports and enum usage

| 2.x | This release |
| --- | --- |
| `PhpMqtt\Client\MqttClient` | `PhpMqtt\Client\Mqtt3Client` |
| `PhpMqtt\Client\Contracts\MqttClient` | `PhpMqtt\Client\Contracts\Client` |
| `MqttClient::MQTT_3_1` / `MqttClient::MQTT_3_1_1` string constants | `Mqtt3ProtocolVersion::MQTT_3_1` / `Mqtt3ProtocolVersion::MQTT_3_1_1` enum cases |
| `MessageType::PUBLISH()` and `$type->equals(...)` | `MessageType::PUBLISH` and `$type === ...` |
| `myclabs/php-enum` dependency | Removed; enums are native PHP enums (PHP 8.1+) |

### Before upgrading

```php
use PhpMqtt\Client\MqttClient;
use PhpMqtt\Client\MessageType;

$mqtt = new MqttClient($server, $port, $clientId, MqttClient::MQTT_3_1_1);

if ($message->getType()->equals(MessageType::PUBLISH())) {
    // handle publish
}
```

### After upgrading

```php
use PhpMqtt\Client\MessageType;
use PhpMqtt\Client\Mqtt3Client;
use PhpMqtt\Client\Mqtt3ProtocolVersion;

$mqtt = new Mqtt3Client($server, $port, $clientId, Mqtt3ProtocolVersion::MQTT_3_1_1);

if ($message->getType() === MessageType::PUBLISH) {
    // handle publish
}
```

## Check custom implementations

- The `Mqtt3Client` constructor keeps the same parameter order as the old `MqttClient`: host, port,
  client id, protocol version enum, repository, logger, and then the optional `Transport` and `Clock`
  test seams. Only the protocol version type changed (string constants became the enum).
- Type-hint `PhpMqtt\Client\Contracts\Client` where only common client operations and hooks are
  needed, or `Mqtt3Client` when MQTT 3 specific APIs are required.
- No compatibility alias for the old `MqttClient` class or `Contracts\MqttClient` interface is
  provided. Update imports and type hints before upgrading.
- Custom `Repository` implementations must add `getSubscriptions(): array` (used to restore local
  subscriptions after a session loss); custom `Contracts\Client` implementations must match the current
  interface, including the server-disconnect hook methods. See the [changelog](CHANGELOG.md) for the full list.
- There is no MQTT 5 packet behavior in `Mqtt3Client`. MQTT 5 is provided exclusively by the separate
  `Mqtt5Client` described in [MQTT 5 support](README.md#mqtt-5-support).

## Check QoS and socket settings

The integer QoS levels remain 0, 1 and 2. If you refer to constants on the old client,
see the [breaking changes](CHANGELOG.md#breaking-changes) for their replacements.
If your application uses `MqttClient::SOCKET_READ_BUFFER_SIZE` to size its own reads,
choose a buffer size in your application instead of relying on the client’s internal buffer.

## Laravel wrapper

The Laravel integration [`php-mqtt/laravel-client`](https://github.com/php-mqtt/laravel-client) is a
separate package and is not modified by this release. The current wrapper release requires
`php-mqtt/client: ^2.1` and is written against `PhpMqtt\Client\MqttClient` and
`PhpMqtt\Client\Contracts\MqttClient`, which are renamed in this release. As a result:

- Laravel applications using the wrapper should stay on `php-mqtt/client` 2.x until a wrapper release
  compatible with this major is published. Do not force `php-mqtt/client` to this release underneath
  the current wrapper.
- A compatible wrapper release must update its service provider/config bindings to `Mqtt3Client` and
  `Contracts\Client`. Adding an MQTT 5 connection driver backed by `Mqtt5Client` (with separate
  connection configuration and repository per client, as described in
  [Using MQTT 3 and MQTT 5 side by side](README.md#using-mqtt-3-and-mqtt-5-side-by-side)) is a follow-up in the
  wrapper package.
- The MQTT 5 client is available directly from this package without the wrapper.
