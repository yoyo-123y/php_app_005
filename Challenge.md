First/Middle/Last Name Regex:

Should hyphenated names like "Mary-Jane" be allowed?

Should names with apostrophes like "O'Connor" be allowed?

Should international characters (accented letters) be permitted?

Phone Validation:

Should we validate specific phone number formats (e.g., 1-555-123-4567) or just 11 consecutive digits?

Are there any country code restrictions beyond "must start with 1"?

Date of Birth:

What should be the maximum age limit, if any?

What date format should we expect (MM/DD/YYYY, DD/MM/YYYY, YYYY-MM-DD)?

Address Validation:

Should we validate specific address components (street, city, zip code)?

Are PO boxes allowed?

Should we validate against a list of valid cities/states?

Account Info Validation
Username Requirements:

Should the "." be required to be somewhere in the middle (not at start/end)?

Are special characters other than "." allowed?

Is there a maximum username length?

Password Complexity:

Should we require specific character types (uppercase, lowercase, numbers, symbols)?

Should we check against common passwords?

Technical Implementation
Error Handling:

Should we show all errors at once or stop at the first error per field?

Should error messages be user-friendly or technical?

Data Persistence:

Should form data be preserved when redirecting back with errors?

Should we implement server-side validation in addition to client-side?

Security:

Should we implement rate limiting or CAPTCHA?

Should passwords be hashed before storage?

Additional Requirements:

Should we require email verification?

Should we validate username uniqueness?