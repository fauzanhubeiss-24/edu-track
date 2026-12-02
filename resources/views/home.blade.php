@extends('layouts.app')
@push('styles')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<style>
    :root {
        --navy: #142b50;
        --navy-deep: #0c1d33;
        --orange: #f58216;
        --orange-dark: #d96808;
        --text: #40516c;
        --muted: #64748b;
        --bg: #f5f8fc;
        --card: #ffffff;
        --line: #e6edf5;
        --radius: 20px;
    }
    *,
    *::before,
    *::after {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }
    html {
        scroll-behavior: smooth;
    }
    body {
        font-family: 'Plus Jakarta Sans', Arial, sans-serif;
        color: var(--navy);
        background: var(--navy-deep);
        overflow-x: hidden;
    }
    img {
        max-width: 100%;
        display: block;
    }
    a {
        color: inherit;
    }
    .navbar {
        width: min(1200px, calc(100% - 40px));
        position: fixed;
        top: 20px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 100;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        padding: 12px 18px 12px 20px;
        background: rgba(255, 255, 255, .96);
        backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, .7);
        border-radius: 999px;
        box-shadow: 0 10px 40px rgba(12, 29, 51, .1);
        transition: box-shadow .3s, transform .3s;
    }
    .navbar.scrolled {
        box-shadow: 0 14px 45px rgba(12, 29, 51, .16);
    }
    .brand {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        font-weight: 800;
        font-size: 22px;
        letter-spacing: -.5px;
        color: var(--navy);
    }
    .brand img {
        width: 38px;
        height: 38px;
        object-fit: contain;
    }
    .brand b {
        color: var(--orange);
    }
    .nav-menu {
        display: flex;
        align-items: center;
        gap: 28px;
    }
    .nav-menu a {
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
        color: #334b6b;
        transition: color .25s;
        position: relative;
    }
    .nav-menu a::after {
        content: "";
        position: absolute;
        left: 0;
        bottom: -6px;
        width: 100%;
        height: 2px;
        border-radius: 2px;
        background: var(--orange);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .25s;
    }
    .nav-menu a:hover,
    .nav-menu a.active {
        color: var(--orange);
    }
    .nav-menu a.active::after,
    .nav-menu a:hover::after {
        transform: scaleX(1);
    }
    .nav-actions {
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 11px 22px;
        border-radius: 999px;
        font-size: 13px;
        font-weight: 700;
        font-family: inherit;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        transition: all .25s ease;
        white-space: nowrap;
    }
    .btn-ghost {
        color: var(--navy);
        border-color: #ffd3ab;
        background: #fff;
    }
    .btn-ghost:hover {
        background: var(--orange);
        color: #fff;
        border-color: var(--orange);
        transform: translateY(-2px);
    }
    .btn-primary {
        background: linear-gradient(135deg, #ff9832, var(--orange));
        color: #fff;
        box-shadow: 0 12px 28px rgba(245, 130, 22, .32);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 16px 34px rgba(245, 130, 22, .42);
        color: #fff;
    }
    .btn svg {
        width: 16px;
        height: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .section {
        padding: 110px 24px;
        position: relative;
    }
    .container {
        width: min(1200px, 100%);
        margin: 0 auto;
    }
    .eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 13px;
        font-weight: 700;
        color: var(--orange);
        margin-bottom: 16px;
        letter-spacing: .2px;
    }
    .eyebrow::before {
        content: "";
        width: 28px;
        height: 2px;
        border-radius: 2px;
        background: var(--orange);
    }
    .section-title {
        font-size: clamp(30px, 4vw, 46px);
        line-height: 1.15;
        letter-spacing: -.8px;
        font-weight: 800;
        margin-bottom: 16px;
    }
    .section-title span {
        color: var(--orange);
    }
    .section-desc {
        font-size: 15px;
        line-height: 1.8;
        color: var(--muted);
        max-width: 640px;
    }
    .section-head {
        text-align: center;
        margin-bottom: 52px;
    }
    .section-head .eyebrow {
        justify-content: center;
    }
    .section-head .eyebrow::before {
        display: none;
    }
    .section-head .section-desc {
        margin: 0 auto;
    }
    .hero {
        min-height: 100vh;
        display: flex;
        align-items: center;
        padding: 130px 24px 70px;
        color: #fff;
        background: linear-gradient(90deg, rgba(12, 29, 51, .88) 0%, rgba(12, 29, 51, .68) 45%, rgba(12, 29, 51, .35) 100%), url('https://smkwikrama.sch.id/storage/1684135144-page.jpg') center/cover no-repeat;
    }
    .hero-grid {
        width: min(1200px, 100%);
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.1fr .9fr;
        gap: 48px;
        align-items: center;
    }
    .hero .eyebrow {
        color: #ffd3ab;
    }
    .hero .eyebrow::before {
        background: #ffd3ab;
    }
    .hero h1 {
        font-size: clamp(36px, 5vw, 58px);
        line-height: 1.1;
        letter-spacing: -1.2px;
        font-weight: 800;
        margin-bottom: 22px;
        max-width: 720px;
    }
    .hero h1 .edu {
        color: #004cb7;
    }
    .hero h1 .track {
        color: var(--orange);
    }
    .hero p {
        font-size: 16px;
        line-height: 1.8;
        color: rgba(255, 255, 255, .86);
        max-width: 600px;
        margin-bottom: 30px;
    }
    .hero-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
        margin-bottom: 42px;
    }
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 14px;
        max-width: 560px;
    }
    .stat {
        padding: 18px;
        border-radius: 16px;
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .14);
        backdrop-filter: blur(10px);
    }
    .stat strong {
        display: block;
        font-size: 24px;
        font-weight: 800;
        color: #fff;
        line-height: 1;
        margin-bottom: 6px;
    }
    .stat span {
        font-size: 12px;
        color: rgba(255, 255, 255, .72);
        font-weight: 600;
    }
    .hero-panel {
        background: rgba(255, 255, 255, .08);
        border: 1px solid rgba(255, 255, 255, .14);
        backdrop-filter: blur(14px);
        border-radius: 28px;
        padding: 28px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .18);
    }
    .panel-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 22px;
    }
    .panel-head h3 {
        font-size: 16px;
        font-weight: 700;
        color: #fff;
    }
    .panel-badge {
        font-size: 11px;
        font-weight: 700;
        color: #bff0cc;
        background: rgba(74, 222, 128, .15);
        padding: 6px 10px;
        border-radius: 999px;
    }
    .panel-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }
    .panel-item {
        display: flex;
        align-items: center;
        gap: 14px;
        padding: 14px;
        background: rgba(255, 255, 255, .07);
        border: 1px solid rgba(255, 255, 255, .08);
        border-radius: 16px;
    }
    .panel-icon {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: rgba(245, 130, 22, .18);
        color: #ffb066;
    }
    .panel-icon svg,
    .feature-icon svg,
    .contact-icon svg {
        width: 22px;
        height: 22px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .panel-item h4 {
        font-size: 13px;
        font-weight: 700;
        color: #fff;
        margin-bottom: 2px;
    }
    .panel-item p {
        font-size: 12px;
        color: rgba(255, 255, 255, .68);
        line-height: 1.5;
        margin: 0;
    }
    .features {
        background: linear-gradient(180deg, #f8fbff 0%, #eef4fb 100%);
    }
    .feature-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 20px;
    }
    .feature-card {
        background: var(--card);
        border: 1px solid var(--line);
        border-radius: var(--radius);
        padding: 28px;
        box-shadow: 0 8px 30px rgba(20, 43, 80, .04);
        transition: transform .3s, box-shadow .3s, border-color .3s;
    }
    .feature-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 20px 45px rgba(20, 43, 80, .1);
        border-color: rgba(245, 130, 22, .25);
    }
    .feature-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: #fff4e8;
        color: var(--orange);
        margin-bottom: 18px;
        transition: all .3s;
    }
    .feature-card:hover .feature-icon {
        background: var(--orange);
        color: #fff;
        transform: scale(1.04);
    }
    .feature-card h3 {
        font-size: 17px;
        font-weight: 700;
        color: var(--navy);
        margin-bottom: 10px;
    }
    .feature-card p {
        font-size: 14px;
        line-height: 1.75;
        color: var(--muted);
    }
    .about {
        color: #fff;
        background: linear-gradient(180deg, rgba(12, 29, 51, .2), rgba(12, 29, 51, .35));
    }
    .about-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 48px;
        align-items: stretch;
    }
    .about .section-desc {
        color: rgba(255, 255, 255, .78);
        margin-bottom: 30px;
    }
    .vm-grid {
        display: grid;
        gap: 16px;
    }
    .vm-card {
        padding: 24px;
        border-radius: 18px;
        background: rgba(255, 255, 255, .96);
        color: var(--navy);
        box-shadow: 0 12px 35px rgba(0, 0, 0, .08);
    }
    .vm-card h3 {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .vm-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--orange);
        flex-shrink: 0;
    }
    .vm-card p,
    .vm-card li {
        font-size: 14px;
        line-height: 1.8;
        color: #53637b;
    }
    .vm-card ul {
        padding-left: 18px;
        display: grid;
        gap: 4px;
    }
    .about-visual {
        border-radius: 28px;
        overflow: hidden;
        position: relative;
        min-height: 460px;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .22);
    }
    .about-visual img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        position: absolute;
        inset: 0;
    }
    .about-visual::after {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(180deg, transparent 45%, rgba(12, 29, 51, .72));
    }
    .about-caption {
        position: absolute;
        left: 24px;
        right: 24px;
        bottom: 24px;
        z-index: 1;
        color: #fff;
    }
    .about-caption strong {
        display: block;
        font-size: 24px;
        font-weight: 800;
        margin-bottom: 6px;
        letter-spacing: -.4px;
    }
    .about-caption span {
        font-size: 14px;
        color: rgba(255, 255, 255, .82);
        line-height: 1.6;
    }
    .contact {
        background: linear-gradient(180deg, #eef4fb 0%, #f8fbff 100%);
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 40px;
        align-items: stretch;
    }
    .contact .section-desc {
        margin-bottom: 28px;
    }
    .contact-list {
        display: grid;
        gap: 14px;
    }
    .contact-item {
        display: flex;
        gap: 14px;
        align-items: flex-start;
        padding: 18px;
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 16px;
    }
    .contact-icon {
        width: 44px;
        height: 44px;
        min-width: 44px;
        border-radius: 12px;
        display: grid;
        place-items: center;
        background: #fff4e8;
        color: var(--orange);
    }
    .contact-item h4 {
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 4px;
        color: var(--navy);
    }
    .contact-item p {
        font-size: 13px;
        color: var(--muted);
        line-height: 1.6;
    }
    .contact-form {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 24px;
        padding: 32px;
        box-shadow: 0 20px 50px rgba(20, 43, 80, .08);
    }
    .contact-form h3 {
        font-size: 24px;
        font-weight: 800;
        letter-spacing: -.5px;
        margin-bottom: 8px;
    }
    .contact-form > p {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 24px;
        line-height: 1.6;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }
    .field {
        margin-bottom: 12px;
    }
    .field label {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #334e68;
        margin-bottom: 6px;
    }
    .field input,
    .field select,
    .field textarea {
        width: 100%;
        padding: 13px 14px;
        border-radius: 12px;
        border: 1px solid #dfe7f0;
        font: inherit;
        font-size: 14px;
        color: var(--navy);
        background: #fbfdff;
        transition: .25s;
    }
    .field textarea {
        min-height: 120px;
        resize: vertical;
    }
    .field input:focus,
    .field select:focus,
    .field textarea:focus {
        outline: none;
        border-color: rgba(245, 130, 22, .5);
        box-shadow: 0 0 0 4px rgba(245, 130, 22, .1);
        background: #fff;
    }
    .btn-submit {
        width: 100%;
        padding: 14px;
        font-size: 14px;
    }
    .footer {
        position: relative;
        overflow: hidden;
        padding: 72px 24px 0;
        background:
            radial-gradient(circle at 18% 0%, rgba(245, 130, 22, .12), transparent 42%),
            radial-gradient(rgba(255, 255, 255, .05) 1px, transparent 1px),
            linear-gradient(180deg, #0c1d33 0%, #081524 100%);
        background-size: auto, 24px 24px, auto;
        color: rgba(255, 255, 255, .7);
        font-size: 14px;
        border-top: 1px solid rgba(255, 255, 255, .08);
    }
    .footer::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--orange), rgba(245, 130, 22, 0) 45%, rgba(245, 130, 22, 0) 55%, var(--orange));
        z-index: 2;
    }
    .footer-cta {
        position: relative;
        z-index: 1;
        width: min(1200px, 100%);
        margin: 0 auto 48px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
        padding: 26px 30px;
        border-radius: 22px;
        border: 1px solid rgba(245, 130, 22, .22);
        background: linear-gradient(120deg, rgba(245, 130, 22, .14), rgba(255, 255, 255, .04) 55%, rgba(255, 255, 255, .02));
    }
    .footer-cta h3 {
        color: #fff;
        font-size: clamp(18px, 2.2vw, 24px);
        font-weight: 800;
        letter-spacing: -.4px;
        margin-bottom: 6px;
    }
    .footer-cta p {
        color: rgba(255, 255, 255, .66);
        font-size: 13.5px;
        line-height: 1.6;
        max-width: 520px;
    }
    .footer-cta .eyebrow {
        margin-bottom: 8px;
    }
    .footer-cta-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .footer-cta .btn-outline {
        background: rgba(255, 255, 255, .06);
        border-color: rgba(255, 255, 255, .22);
        color: #fff;
    }
    .footer-cta .btn-outline:hover {
        background: #fff;
        border-color: #fff;
        color: var(--navy);
        transform: translateY(-2px);
    }
    .footer-status {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 7px 14px;
        border-radius: 999px;
        background: rgba(74, 222, 128, .1);
        border: 1px solid rgba(74, 222, 128, .22);
        color: #86efac;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }
    .footer-status::before {
        content: "";
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: #4ade80;
        box-shadow: 0 0 0 4px rgba(74, 222, 128, .15);
    }
    .footer-meta {
        display: flex;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
    }
    .footer-grid {
        position: relative;
        z-index: 1;
        width: min(1200px, 100%);
        margin: 0 auto;
        display: grid;
        grid-template-columns: 1.4fr .9fr 1.1fr 1.2fr;
        gap: 40px;
        padding-bottom: 56px;
    }
    .footer-brand .brand {
        color: #fff;
        font-size: 32px;
        gap: 14px;
    }
    .footer-brand .brand img {
        width: 58px;
        height: 58px;
    }
    .footer-brand p {
        margin: 18px 0 22px;
        line-height: 1.8;
        color: rgba(255, 255, 255, .66);
        max-width: 340px;
    }
    .footer-badges {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }
    .footer-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 8px 14px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }
    .footer-badge svg {
        width: 15px;
        height: 15px;
        stroke: currentColor;
        fill: none;
        stroke-width: 2;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .footer-badge.solid {
        background: rgba(245, 130, 22, .14);
        border: 1px solid rgba(245, 130, 22, .32);
        color: #ffb066;
    }
    .footer-badge.outline {
        background: rgba(255, 255, 255, .05);
        border: 1px solid rgba(255, 255, 255, .14);
        color: rgba(255, 255, 255, .82);
    }
    .footer-col h4 {
        color: #fff;
        font-size: 15px;
        font-weight: 700;
        margin-bottom: 18px;
        letter-spacing: .2px;
    }
    .footer-links {
        display: grid;
        gap: 12px;
    }
    .footer-links a {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        color: rgba(255, 255, 255, .68);
        font-size: 14px;
        text-decoration: none;
        transition: color .25s, transform .25s;
    }
    .footer-links a:hover {
        color: var(--orange);
        transform: translateX(4px);
    }
    .footer-links svg {
        width: 16px;
        height: 16px;
        min-width: 16px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
        opacity: .75;
    }
    .footer-contact {
        display: grid;
        gap: 12px;
    }
    .footer-contact-item {
        display: flex;
        gap: 12px;
        align-items: flex-start;
        padding: 14px;
        border-radius: 14px;
        background: rgba(255, 255, 255, .045);
        border: 1px solid rgba(255, 255, 255, .08);
    }
    .footer-contact-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 10px;
        display: grid;
        place-items: center;
        background: rgba(245, 130, 22, .16);
        color: #ffb066;
    }
    .footer-contact-icon svg {
        width: 18px;
        height: 18px;
        stroke: currentColor;
        fill: none;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .footer-contact-item h5 {
        color: #fff;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 3px;
    }
    .footer-contact-item p {
        font-size: 12.5px;
        line-height: 1.55;
        color: rgba(255, 255, 255, .6);
        word-break: break-word;
    }
    .footer-bottom {
        position: relative;
        z-index: 1;
        width: min(1200px, 100%);
        margin: 0 auto;
        padding: 24px 0 110px;
        border-top: 1px solid rgba(255, 255, 255, .08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        flex-wrap: wrap;
    }
    .footer-bottom p {
        font-size: 13px;
        color: rgba(255, 255, 255, .55);
    }
    .footer-bottom p b {
        color: #fff;
        font-weight: 700;
    }
    .footer-social {
        display: flex;
        gap: 10px;
    }
    .footer-social a {
        width: 38px;
        height: 38px;
        border-radius: 11px;
        display: grid;
        place-items: center;
        background: rgba(255, 255, 255, .06);
        border: 1px solid rgba(255, 255, 255, .08);
        color: rgba(255, 255, 255, .75);
        transition: all .25s;
    }
    .footer-social a:hover {
        color: #fff;
        transform: translateY(-3px);
    }
    .footer-social a.social-ig:hover {
        background: radial-gradient(circle at 30% 107%, #fdf497 0%, #fdf497 5%, #fd5949 45%, #d6249f 60%, #285aeb 90%);
        border-color: transparent;
    }
    .footer-social a.social-yt:hover {
        background: #ff0000;
        border-color: #ff0000;
    }
    .footer-social a.social-x:hover,
    .footer-social a.social-tiktok:hover {
        background: #000;
        border-color: rgba(255, 255, 255, .28);
    }
    .footer-social svg {
        width: 17px;
        height: 17px;
        fill: none;
        stroke: currentColor;
        stroke-width: 1.8;
        stroke-linecap: round;
        stroke-linejoin: round;
    }
    .footer-watermark {
        position: absolute;
        left: 50%;
        bottom: 0;
        transform: translateX(-50%);
        width: 100%;
        text-align: center;
        font-size: clamp(80px, 16vw, 240px);
        font-weight: 800;
        letter-spacing: -4px;
        line-height: .78;
        color: rgba(255, 255, 255, .035);
        white-space: nowrap;
        pointer-events: none;
        user-select: none;
        z-index: 0;
    }
    .reveal {
        opacity: 0;
        transform: translateY(28px);
        transition: opacity .7s ease, transform .7s cubic-bezier(.2, .7, .2, 1);
    }
    .reveal.visible {
        opacity: 1;
        transform: none;
    }
    @media (max-width: 1024px) {
        .hero-grid,
        .about-grid,
        .contact-grid {
            grid-template-columns: 1fr;
        }
        .footer-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .hero-panel {
            max-width: 680px;
        }
        .about-visual {
            min-height: 340px;
        }
    }
    @media (max-width: 860px) {
        .navbar {
            border-radius: 24px;
            flex-wrap: wrap;
            justify-content: center;
            padding: 14px 16px;
        }
        .brand {
            width: 100%;
            justify-content: center;
        }
        .nav-menu {
            order: 3;
            width: 100%;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .nav-actions {
            order: 2;
        }
        .feature-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
        .hero {
            padding-top: 190px;
        }
    }
    @media (max-width: 640px) {
        .section {
            padding: 88px 18px;
        }
        .hero {
            padding: 185px 18px 56px;
            min-height: auto;
        }
        .hero-stats,
        .feature-grid,
        .form-row {
            grid-template-columns: 1fr;
        }
        .nav-menu {
            gap: 14px;
        }
        .nav-menu a {
            font-size: 13px;
        }
        .btn {
            padding: 10px 18px;
        }
        .contact-form {
            padding: 24px;
        }
        .footer {
            padding: 56px 18px 0;
        }
        .footer-cta {
            flex-direction: column;
            align-items: flex-start;
            padding: 22px;
            margin-bottom: 36px;
        }
        .footer-grid {
            grid-template-columns: 1fr;
            gap: 32px;
            padding-bottom: 40px;
        }
        .footer-bottom {
            flex-direction: column;
            text-align: center;
            padding-bottom: 90px;
        }
        .footer-meta {
            justify-content: center;
        }
    }
    @media (prefers-reduced-motion: reduce) {
        html {
            scroll-behavior: auto;
        }
        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
        .reveal {
            opacity: 1;
            transform: none;
        }
    }
</style>
@endpush
@section('content')
<nav class="navbar" id="navbar">
    <a href="#beranda" class="brand">
        <img src="{{ asset('images/edutrack-logo.png') }}" alt="Logo EduTrack">
        <span>
            Edu
            <b>
                Track
            </b>
        </span>
    </a>
    <div class="nav-menu">
        <a href="#beranda" class="active">
            Beranda
        </a>
        <a href="#fitur">
            Fitur
        </a>
        <a href="#tentang">
            Tentang
        </a>
        <a href="#kontak">
            Kontak
        </a>
    </div>
    <div class="nav-actions">
        <a href="{{ url('/login') }}" class="btn btn-ghost">
            Login
        </a>
        <a href="{{ url('/register') }}" class="btn btn-primary">
            Register
        </a>
    </div>
</nav>
<section class="hero" id="beranda">
    <div class="hero-grid">
        <div class="reveal">
            <div class="eyebrow">
                Sistem Monitoring Akademik
            </div>
            <h1>
                Kelola akademik sekolah lebih rapi dengan
                <span class="edu">
                    Edu
                </span>
                <span class="track">
                    Track
                </span>
            </h1>
            <p>
                Satu tempat untuk memantau siswa, nilai, kehadiran, mata pelajaran, dan pembinaan. Data penting lebih mudah dicari, diperbarui, dan dilaporkan.
            </p>
            <div class="hero-actions">
                <a href="{{ url('/register') }}" class="btn btn-primary">
                    Mulai Sekarang
                    <svg viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M5 12h14M13 6l6 6-6 6"/>
                    </svg>
                </a>
                <a href="#fitur" class="btn btn-ghost">
                    Lihat Fitur
                </a>
            </div>
            <div class="hero-stats">
                <div class="stat">
                    <strong>
                        7
                    </strong>
                    <span>
                        Modul utama
                    </span>
                </div>
                <div class="stat">
                    <strong>
                        1
                    </strong>
                    <span>
                        Dashboard terpadu
                    </span>
                </div>
                <div class="stat">
                    <strong>
                        Real-time
                    </strong>
                    <span>
                        Pemantauan data
                    </span>
                </div>
            </div>
        </div>
        <div class="hero-panel reveal">
            <div class="panel-head">
                <h3>
                    Yang bisa dipantau
                </h3>
                <span class="panel-badge">
                    Terintegrasi
                </span>
            </div>
            <div class="panel-list">
                <div class="panel-item">
                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                            <circle cx="8.5" cy="7" r="4"/>
                            <path d="M20 8v6M23 11h-6"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Data Siswa
                        </h4>
                        <p>
                            Profil, kelas, dan informasi siswa tersimpan rapi.
                        </p>
                    </div>
                </div>
                <div class="panel-item">
                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 3v18h18"/>
                            <path d="M7 16l4-4 4 3 5-7"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Nilai & Kehadiran
                        </h4>
                        <p>
                            Perkembangan akademik dan absensi dalam satu alur.
                        </p>
                    </div>
                </div>
                <div class="panel-item">
                    <div class="panel-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Pembinaan & Laporan
                        </h4>
                        <p>
                            Catatan pembinaan dan laporan siap ditinjau kapan saja.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="section features" id="fitur">
    <div class="container">
        <div class="section-head reveal">
            <div class="eyebrow">
                Fitur Unggulan
            </div>
            <h2 class="section-title">
                Semua kebutuhan akademik dalam satu sistem
            </h2>
            <p class="section-desc">
                Setiap modul dirancang untuk membantu admin sekolah mengelola data dengan cepat, jelas, dan terstruktur.
            </p>
        </div>
        <div class="feature-grid">
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <path d="M20 8v6M23 11h-6"/>
                    </svg>
                </div>
                <h3>
                    Data Siswa
                </h3>
                <p>
                    Kelola identitas, kelas, dan data siswa tanpa pencatatan yang tersebar.
                </p>
            </article>
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3v18h18"/>
                        <path d="M7 16l4-4 4 3 5-7"/>
                    </svg>
                </div>
                <h3>
                    Data Nilai
                </h3>
                <p>
                    Catat dan pantau nilai akademik agar perkembangan siswa mudah dibaca.
                </p>
            </article>
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                </div>
                <h3>
                    Kehadiran
                </h3>
                <p>
                    Rekam absensi harian dan lihat riwayat kehadiran dengan cepat.
                </p>
            </article>
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                </div>
                <h3>
                    Mata Pelajaran
                </h3>
                <p>
                    Atur daftar mata pelajaran dan hubungkannya dengan data akademik.
                </p>
            </article>
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                </div>
                <h3>
                    Pembinaan Siswa
                </h3>
                <p>
                    Dokumentasikan pembinaan dan tindak lanjut perkembangan siswa.
                </p>
            </article>
            <article class="feature-card reveal">
                <div class="feature-icon">
                    <svg viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/>
                        <path d="M14 2v6h6M8 13h8M8 17h6"/>
                    </svg>
                </div>
                <h3>
                    Laporan
                </h3>
                <p>
                    Susun laporan dari data yang sudah tercatat untuk kebutuhan evaluasi.
                </p>
            </article>
        </div>
    </div>
</section>
<section class="section about" id="tentang">
    <div class="container about-grid">
        <div class="reveal">
            <div class="eyebrow">
                Tentang EduTrack
            </div>
            <h2 class="section-title">
                Dibuat untuk kerja administrasi yang
                <span>
                    lebih jelas
                </span>
            </h2>
            <p class="section-desc">
                EduTrack membantu sekolah mengelola data akademik, kehadiran, nilai, dan pembinaan dalam satu alur kerja. Tim admin bisa fokus pada keputusan, bukan mencari data.
            </p>
            <div class="vm-grid">
                <div class="vm-card">
                    <h3>
                        <span class="vm-dot">
                        </span>
                        Visi
                    </h3>
                    <p>
                        Mendukung sekolah membangun pengelolaan akademik yang tertib, transparan, dan mudah dipantau.
                    </p>
                </div>
                <div class="vm-card">
                    <h3>
                        <span class="vm-dot">
                        </span>
                        Misi
                    </h3>
                    <ul>
                        <li>
                            Menyediakan sistem digital untuk data akademik sekolah.
                        </li>
                        <li>
                            Menyederhanakan pencatatan nilai, kehadiran, dan pembinaan.
                        </li>
                        <li>
                            Menyajikan informasi yang siap dipakai untuk evaluasi.
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="about-visual reveal">
            <img src="https://smkwikrama.sch.id/storage/1701159048-berita$berita.JPG" alt="Kegiatan sekolah">
            <div class="about-caption">
                <strong>
                    Data sekolah, satu dashboard
                </strong>
                <span>
                    Pantau aktivitas akademik dan pembinaan siswa dari satu sistem.
                </span>
            </div>
        </div>
    </div>
</section>
<section class="section contact" id="kontak">
    <div class="container contact-grid">
        <div class="reveal">
            <div class="eyebrow">
                Kontak
            </div>
            <h2 class="section-title">
                Butuh informasi lebih lanjut?
            </h2>
            <p class="section-desc">
                Kirim pertanyaan, saran, atau kebutuhan implementasi. Tim sekolah dapat menyesuaikan penggunaan EduTrack dengan alur kerja yang ada.
            </p>
            <div class="contact-list">
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M20 10c0 5-8 12-8 12S4 15 4 10a8 8 0 1 1 16 0Z"/>
                            <circle cx="12" cy="10" r="2.5"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Alamat
                        </h4>
                        <p>
                            Jl. Raya Wangun, Kel. Sindangsari, Bogor Timur
                        </p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.4 19.4 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7l.5 2.8a2 2 0 0 1-.6 1.9L7.7 9.7a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 1.9-.6l2.8.5a2 2 0 0 1 1.7 2.6Z"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Telepon
                        </h4>
                        <p>
                            (0251) 8242411
                        </p>
                    </div>
                </div>
                <div class="contact-item">
                    <div class="contact-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>
                    <div>
                        <h4>
                            Email
                        </h4>
                        <p>
                            edutrack@gmail.com
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div class="contact-form reveal">
            <h3>
                Kirim Pesan
            </h3>
            <p>
                Isi form di bawah ini dan kami akan merespons secepatnya.
            </p>
            <form onsubmit="event.preventDefault(); this.querySelector('button').textContent='Pesan terkirim'; this.reset();">
                <div class="form-row">
                    <div class="field">
                        <label for="nama">
                            Nama Lengkap
                        </label>
                        <input id="nama" type="text" placeholder="Nama Anda" required>
                    </div>
                    <div class="field">
                        <label for="email">
                            Email
                        </label>
                        <input id="email" type="email" placeholder="nama@email.com" required>
                    </div>
                </div>
                <div class="field">
                    <label for="topik">
                        Topik
                    </label>
                    <select id="topik" required>
                        <option value="">
                            Pilih topik
                        </option>
                        <option>
                            Pertanyaan
                        </option>
                        <option>
                            Saran
                        </option>
                        <option>
                            Bantuan
                        </option>
                        <option>
                            Lainnya
                        </option>
                    </select>
                </div>
                <div class="field">
                    <label for="pesan">
                        Pesan
                    </label>
                    <textarea id="pesan" placeholder="Tulis pesan Anda..." required></textarea>
                </div>
                <button type="submit" class="btn btn-primary btn-submit">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</section>
<footer class="footer">
    <div class="footer-cta">
        <div>
            <div class="eyebrow">
                EduTrack
            </div>
            <h3>
                Catat data sekolah di satu tempat
            </h3>
            <p>
                Siswa daftar pakai email sendiri. Admin masuk memakai akun yang sudah disiapkan.
            </p>
        </div>
        <div class="footer-cta-actions">
            <a href="{{ url('/register') }}" class="btn btn-primary">
                Daftar
            </a>
            <a href="{{ url('/login') }}" class="btn btn-outline">
                Masuk
            </a>
        </div>
    </div>
    <div class="footer-grid">
        <div class="footer-brand">
            <a href="#beranda" class="brand">
                <img src="{{ asset('images/edutrack-logo.png') }}" alt="Logo EduTrack">
                <span>
                    Edu
                    <b>
                        Track
                    </b>
                </span>
            </a>
            <p>
                EduTrack menyimpan data siswa, nilai, kehadiran, dan pembinaan. Admin mengelola datanya, siswa hanya bisa melihat.
            </p>
            <div class="footer-badges">
                <span class="footer-badge solid">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    Admin kelola data
                </span>
                <span class="footer-badge outline">
                    <svg viewBox="0 0 24 24">
                        <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    Siswa lihat data
                </span>
            </div>
        </div>
        <div class="footer-col">
            <h4>
                Navigasi
            </h4>
            <div class="footer-links">
                <a href="#beranda">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    Beranda
                </a>
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    Fitur
                </a>
                <a href="#tentang">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    Tentang
                </a>
                <a href="#kontak">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    Kontak
                </a>
                <a href="{{ url('/login') }}">
                    <svg viewBox="0 0 24 24">
                        <path d="M9 18l6-6-6-6"/>
                    </svg>
                    Login
                </a>
            </div>
        </div>
        <div class="footer-col">
            <h4>
                Modul
            </h4>
            <div class="footer-links">
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/>
                        <circle cx="8.5" cy="7" r="4"/>
                        <path d="M20 8v6M23 11h-6"/>
                    </svg>
                    Data Siswa
                </a>
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <path d="M3 3v18h18"/>
                        <path d="M7 16l4-4 4 3 5-7"/>
                    </svg>
                    Data Nilai
                </a>
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    Kehadiran
                </a>
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/>
                        <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
                    </svg>
                    Mata Pelajaran
                </a>
                <a href="#fitur">
                    <svg viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                    </svg>
                    Pembinaan & Laporan
                </a>
            </div>
        </div>
        <div class="footer-col">
            <h4>
                Kontak
            </h4>
            <div class="footer-contact">
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <svg viewBox="0 0 24 24">
                            <path d="M3 21h18"/>
                            <path d="M5 21V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16"/>
                            <path d="M9 7h1M14 7h1M9 11h1M14 11h1M9 15h1M14 15h1"/>
                        </svg>
                    </div>
                    <div>
                        <h5>
                            Admin Sekolah
                        </h5>
                        <p>
                            Jl. Raya Wangun, Bogor Timur
                        </p>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <svg viewBox="0 0 24 24">
                            <rect x="3" y="5" width="18" height="14" rx="2"/>
                            <path d="m3 7 9 6 9-6"/>
                        </svg>
                    </div>
                    <div>
                        <h5>
                            Email Bantuan
                        </h5>
                        <p>
                            edutrack@gmail.com
                        </p>
                    </div>
                </div>
                <div class="footer-contact-item">
                    <div class="footer-contact-icon">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="12" r="9"/>
                            <path d="M12 7v5l3 2"/>
                        </svg>
                    </div>
                    <div>
                        <h5>
                            Jam Layanan
                        </h5>
                        <p>
                            Senin - Jumat, 07:00 - 15:30 WIB
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom">
        <p>
            &copy; {{ date('Y') }} <b>EduTrack</b>. Sistem data akademik sekolah.
        </p>
        <div class="footer-meta">
            <span class="footer-status">
                Akses admin dan siswa
            </span>
            <div class="footer-social">
            <a href="#" class="social-ig" aria-label="Instagram">
                <svg viewBox="0 0 24 24">
                    <rect x="2.5" y="2.5" width="19" height="19" rx="5"/>
                    <circle cx="12" cy="12" r="4.2"/>
                    <path d="M17.5 6.5h.01"/>
                </svg>
            </a>
            <a href="#" class="social-yt" aria-label="YouTube">
                <svg viewBox="0 0 24 24">
                    <rect x="2" y="5.5" width="20" height="13" rx="4"/>
                    <path d="m10 9.5 5 2.5-5 2.5z"/>
                </svg>
            </a>
            <a href="#" class="social-x" aria-label="X">
                <svg viewBox="0 0 24 24">
                    <path d="M4 4l16 16"/>
                    <path d="M20 4 4 20"/>
                </svg>
            </a>
            <a href="#" class="social-tiktok" aria-label="TikTok">
                <svg viewBox="0 0 24 24">
                    <path d="M15 3v10.5a4.5 4.5 0 1 1-4.5-4.5"/>
                    <path d="M15 3c.5 2.5 2 4 4.5 4.3"/>
                </svg>
            </a>
            </div>
        </div>
    </div>
    <div class="footer-watermark" aria-hidden="true">
        EduTrack
    </div>
</footer>
@endsection
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const navbar = document.getElementById('navbar');
    const menuLinks = document.querySelectorAll('.nav-menu a[href^="#"]');
    const sections = document.querySelectorAll('#beranda, #fitur, #tentang, #kontak');
    const revealElements = document.querySelectorAll('.reveal');

    function ubahNavbarSaatScroll() {
        navbar.classList.toggle('scrolled', window.scrollY > 24);
    }

    ubahNavbarSaatScroll();
    window.addEventListener('scroll', ubahNavbarSaatScroll, { passive: true });

    menuLinks.forEach(function (link) {
        link.addEventListener('click', function (event) {
            const tujuanId = link.getAttribute('href');
            const tujuanSection = document.querySelector(tujuanId);

            if (!tujuanSection) {
                return;
            }

            event.preventDefault();

            const posisiTujuan = Math.max(0, tujuanSection.getBoundingClientRect().top + window.scrollY - 110);

            window.scrollTo({
                top: posisiTujuan,
                behavior: 'smooth'
            });

            history.replaceState(null, '', tujuanId);
        });
    });

    if ('IntersectionObserver' in window) {
        const navObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) {
                    return;
                }

                const idSectionAktif = '#' + entry.target.id;
                menuLinks.forEach(function (link) {
                    link.classList.toggle('active', link.getAttribute('href') === idSectionAktif);
                });
            });
        }, {
            rootMargin: '-35% 0px -55% 0px',
            threshold: 0
        });

        sections.forEach(function (section) {
            navObserver.observe(section);
        });

        const revealObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    revealObserver.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.12,
            rootMargin: '0px 0px -30px 0px'
        });

        revealElements.forEach(function (element) {
            revealObserver.observe(element);
        });
    } else {
        revealElements.forEach(function (element) {
            element.classList.add('visible');
        });
    }
});
</script>
@endpush
