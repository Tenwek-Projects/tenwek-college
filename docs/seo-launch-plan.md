# College search growth and launch plan

Implemented: production canonical URLs and consistent college identities, staging noindex headers, page metadata defaults, health sciences Course markup, corrected organisation logo and hospital affiliation, indexable-only school pages in the sitemap, and real lastmod dates instead of a daily homepage date. Preserve the existing homepage title.

## Priority search topics

| Page | Queries and reader need |
| --- | --- |
| / | Tenwek college, Tenwek Hospital College, colleges in Bomet |
| /cohs | Tenwek nursing college, health sciences college in Bomet |
| /cohs/diploma-in-nursing | Tenwek nursing requirements, KRCHN diploma Kenya |
| /cohs/diploma-in-clinical-medicine | Tenwek clinical medicine requirements, clinical medicine diploma Kenya |
| /cohs/application-forms | Tenwek application forms, nursing application forms |
| /soc/academic-programmes | chaplaincy courses Kenya, certificate and diploma in chaplaincy |
| /soc/admissions | Tenwek chaplaincy admission requirements and intakes |
| /soc/fee | Tenwek chaplaincy fees and how to pay |

## Before switching the live domain

1. Crawl the current official WordPress site and preserve every indexed URL. Map changed paths to one-hop permanent redirects; preserve valuable PDF URLs. Do not redirect unrelated missing pages to the homepage.
2. Confirm fees, programme eligibility, programme duration, intakes, accreditation, contact details and campus map with the college. Publish verified information on each relevant programme page. Do not invent accreditations or intake dates.
3. Check production HTTPS, mobile rendering, successful form submissions, image sizes and Core Web Vitals. Ensure the host sets APP_URL to the production URL and SEO_PRODUCTION_URL remains https://tenwekhospitalcollege.ac.ke.
4. Verify Search Console ownership of the live domain and record existing indexed URLs, queries, clicks and impressions before migration.

## At launch

1. Deploy this application to the official domain, verify production responses have no accidental noindex headers or tags, and confirm staging keeps noindex.
2. Submit the production sitemap in Google Search Console. Inspect the homepage, both school homepages and both diploma pages. Confirm their Google-selected canonical after processing.
3. Deploy the verified legacy URL redirect map. Monitor 404s, redirect chains, crawl failures and application downloads.
4. Update the college Google Business Profile with accurate campus details, official website, photographs and contacts. Confirm the map pin with staff before editing it.

## Ongoing work

Publish substantive answers to applicant questions: entry requirements, fee breakdowns, application steps, clinical learning, accommodation and student support. Link answers directly from programme and admissions pages. Use real staff attribution and review dates. Seek legitimate links from the hospital, professional partners and education directories; avoid purchased links or repetitive location pages.

Review Search Console monthly by branded searches, nursing, clinical medicine and chaplaincy, with Kenya as the country filter. Track enquiries and completed applications alongside rankings. Prioritise pages with impressions but low clicks and questions for which the college has strong verified answers. Rankings are controlled by search engines and cannot be guaranteed.
