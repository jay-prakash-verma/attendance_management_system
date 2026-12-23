package com.snscollege.attendance;

import static org.junit.jupiter.api.Assertions.assertFalse;
import static org.junit.jupiter.api.Assertions.assertNotEquals;
import static org.junit.jupiter.api.Assertions.assertTrue;
import org.junit.jupiter.api.Test;

class PasswordHasherTest {
    private final PasswordHasher passwords = new PasswordHasher();

    @Test
    void hashesNewPasswordsAndChecksThem() {
        String encoded = passwords.hash("safe-passphrase");

        assertNotEquals("safe-passphrase", encoded);
        assertTrue(passwords.isHashed(encoded));
        assertTrue(passwords.matches("safe-passphrase", encoded));
        assertFalse(passwords.matches("wrong-password", encoded));
    }

    @Test
    void acceptsLegacyPlaintextUntilItCanBeUpgradedOnLogin() {
        assertFalse(passwords.isHashed("legacy-password"));
        assertTrue(passwords.matches("legacy-password", "legacy-password"));
        assertFalse(passwords.matches("incorrect", "legacy-password"));
    }
}
