<?php
/**
 * Tell whether an IP belongs to a comma-separated list of IPs or CIDR ranges.
 * Invalid entries never match.
 */
return static function (string $ip, string $trusted): bool {
    $address = @inet_pton($ip);

    if ($address === false) {
        return false;
    }

    $to_bits = static fn (string $packed): string => implode('', array_map(
        static fn (string $byte): string => sprintf('%08b', ord($byte)),
        str_split($packed)
    ));

    foreach (explode(',', $trusted) as $range) {
        [$network, $prefix] = array_pad(explode('/', trim($range), 2), 2, null);
        $network = @inet_pton($network);

        if ($network === false || strlen($network) !== strlen($address)) {
            continue;
        }

        $max_prefix = strlen($network) * 8;
        $prefix ??= (string) $max_prefix;

        if (!ctype_digit($prefix) || (int) $prefix > $max_prefix) {
            continue;
        }

        if (strncmp($to_bits($address), $to_bits($network), (int) $prefix) === 0) {
            return true;
        }
    }

    return false;
};
