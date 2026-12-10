
# Meirani Siti Fatimah — Portfolio Website

A personal portfolio website for **Meirani Siti Fatimah**, an **AR Experience Developer, Creative Technologist, and Digital Creator** who is also actively working as a freelancer.

The website serves as both a personal branding platform and a professional portfolio to showcase AR creations, creative projects, digital activities, blog posts, and various social media and business channels.

> **AR Experience Developer · Creative Technologist · Digital Creator**AA

---

## Table of Contents

- [1. Project Overview](#1-project-overview)
- [2. Technology Stack](#2-technology-stack)
- [3. Website Pages](#3-website-pages)
- [4. Social Media & External Links](#4-social-media--external-links)
- [5. Branding & Customization](#5-branding--customization)
- [6. Brands](#6-brands)
- [7. Database Planning](#7-database-planning)
- [8. Admin Dashboard](#8-admin-dashboard)
- [9. Music & Media](#9-music--media)
- [10. Security Planning](#10-security-planning)
- [11. Development Roadmap](#11-development-roadmap)
- [12. Current Project Status](#12-current-project-status)

---

## 1. Project Overview

A personal portfolio website for Meirani Siti Fatimah, designed as a personal branding platform and professional portfolio.

The website will showcase:

- Augmented Reality (AR) experiences.
- Creative and digital projects.
- Professional activities.
- Blog articles.
- Personal and business brands.
- Social media and external platforms.

## 2. Technology Stack

The planned technology stack:

| Technology | Purpose |
|---|---|
| Laravel | Backend |
| Inertia.js | Frontend and backend integration |
| React | Frontend |
| Tailwind CSS | Styling |
| Filament | Admin Dashboard |
| MySQL | Database |
| Spatie Media Library | Media Management |

> SEO and Server-Side Rendering (SSR) optimization will be discussed in a later stage of development.

---

## 3. Website Pages

### Public Website

#### Home

- Hero section.
- Profile photo/video.
- Music beat-synchronized animations.
- Music player.
- Featured projects.
- About Me.
- Brands.
- Social media links.
- Latest blog posts.

#### Projects

- Complete project listing.
- Filter projects by platform.
- Project thumbnails and information.
- Pagination or load more functionality.

#### Project Detail

- Project information.
- Project description and tools used.
- Media gallery.
- YouTube embed.
- Links to try AR effects.

#### Blog

- Article listing.
- Cover images, titles, and excerpts.
- Article detail pages.

#### Contact

- WhatsApp.
- TikTok.
- Instagram.
- Snapchat.
- Email.
- LinkedIn.
- Other platforms.

#### 404 Page

A custom page displayed when visitors access unavailable or non-existent URLs.

> The website will not use a contact form. Visitors will be directed to WhatsApp and social media channels for direct communication.

---

## 4. Social Media & External Links

All social media and external links will be managed through the admin dashboard, allowing administrators to add, edit, delete, and reorder links.

### Planned Channels

| Platform | Type |
|---|---|
| TikTok Personal | Social Media |
| Instagram Personal | Social Media |
| Snapchat | Social Media |
| CapCut Templates | Creative Platform |
| TikTok Business | Business |
| Spotify | Music |
| YouTube | Video Platform |
| Collshp | Storefront |
| Saweria | Donation Platform |
| Email | Contact |
| LinkedIn | Professional Network |

**Collshp:** https://collshp.com/merafx?view=storefront

---

## 5. Branding & Customization

The website will feature a **pastel pink visual theme** with a creative and modern aesthetic.

### Admin Customization

The following settings will be manageable through the admin dashboard:

- Predefined color presets.
- Predefined font selections.
- Hero image/video.
- Profile picture.
- About section.
- Logo and brand information.

> Colors and fonts will use predefined presets instead of unrestricted custom inputs to maintain design consistency and readability.

---

## 6. Brands

Two brands will be featured on the website:

| Brand | Description |
|---|---|
| BloomPixel Works | An AR creation and template studio. |
| Merafa Savory | The second brand. |

Both brands will be managed using a dedicated `brands` database table.

---

## 7. Database Planning

### Initial Database Structure

| Table | Purpose |
|---|---|
| `users` | Administrator accounts |
| `site_settings` | Website settings |
| `social_links` | Social media and external links |
| `brands` | Brand information |
| `platforms` | List of AR platforms |
| `projects` | Project data |
| `posts` | Blog content |
| `tracks` | Music tracks |
| `media` | Spatie Media Library management |

### Potential Additional Tables

| Table | Purpose |
|---|---|
| `page_views` | Page visit statistics |
| `link_clicks` | Click tracking for WhatsApp, social media, and project links |

> The database structure is not yet finalized and will be discussed further before creating the Entity Relationship Diagram (ERD) and database migrations.

---

## 8. Admin Dashboard

The admin dashboard will be built using **Filament**.

### Management Features

- Statistics dashboard.
- CRUD Projects.
- CRUD Posts.
- CRUD Brands.
- CRUD Social Links.
- CRUD Platforms.
- Website settings.
- Theme and font settings.
- Music management.
- Media uploads and management.

### Dashboard Statistics

The planned statistics include:

- Total visitors today.
- Visitors over the last 7 and 30 days.
- Page views.
- Unique visitors.
- Visitor analytics charts.
- Most popular pages.
- Traffic sources.
- Visitor devices.
- Number of WhatsApp and social link clicks.

> Visitor counts will be estimates based on the tracking system rather than absolute figures.

---

## 9. Music & Media

- Music will use custom audio or royalty-free tracks.
- Music will only play after user interaction.
- The music player will continue playing when navigating between pages.
- Hero animations may synchronize with the music beat.
- Project videos will use YouTube embeds.
- Profile photos and videos will initially use placeholders.

---

## 10. Security Planning

Admin security will be a top priority.

### Planned Security Measures

- [ ] Restrict dashboard access to registered accounts only.
- [ ] Disable public registration.
- [ ] Enforce strong passwords.
- [ ] Enable Two-Factor Authentication (2FA).
- [ ] Implement login rate limiting.
- [ ] Require HTTPS.
- [ ] Restrict uploaded file types and sizes.
- [ ] Perform regular database and media backups.
- [ ] Implement different access permissions for each administrator.
- [ ] Maintain activity logs for data modifications.

---

## 11. Development Roadmap

The planned development phases:

- [ ] Finalize requirements and database analysis.
- [ ] Create the Entity Relationship Diagram (ERD).
- [ ] Set up Laravel, Inertia.js, React, and Filament.
- [ ] Create database migrations and models.
- [ ] Develop the admin dashboard.
- [ ] Develop the public-facing website.
- [ ] Integrate backend data with the frontend.
- [ ] Implement SEO and SSR.
- [ ] Implement visitor analytics.
- [ ] Perform testing, optimization, and deployment.

---

## 12. Current Project Status

**Status: Analysis & Planning**

Database implementation has not started yet.

### Next Discussion Priorities

- Finalize the database table structure.
- Define relationships between tables.
- Create the ERD.
- Determine detailed admin dashboard features.
- Prepare for Laravel and Filament implementation.

> **Note:** The database structure described above is still an initial proposal and may change based on further analysis and project requirements.

---

## License

License information will be determined later.
