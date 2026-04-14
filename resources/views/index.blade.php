<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GoCarbu — L'app automobile N°1 en Côte d'Ivoire</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0
        }

        html {
            scroll-behavior: smooth
        }

        body {
            font-family: 'Inter', sans-serif;
            color: #1E293B;
            overflow-x: hidden
        }

        :root {
            --p: #FF6B35;
            --pd: #E55A26;
            --pl: #FFF0EB;
            --s: #1A1A2E;
            --ok: #10B981;
            --warn: #F59E0B;
            --info: #3B82F6;
            --text: #1E293B;
            --muted: #64748B;
            --border: #E2E8F0;
            --bg: #F8FAFC
        }

        /* NAVBAR */
        .nb {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            padding: 18px 0;
            transition: .3s
        }

        .nb.sc {
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(20px);
            box-shadow: 0 1px 20px rgba(0, 0, 0, .08);
            padding: 12px 0
        }

        .ni {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 32px
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none
        }

        .logo-ic {
            width: 40px;
            height: 40px;
            background: var(--p);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            flex-shrink: 0
        }

        .logo-tx {
            font-size: 18px;
            font-weight: 800;
            color: #fff;
            transition: color .3s
        }

        .nb.sc .logo-tx {
            color: var(--text)
        }

        .nl {
            display: flex;
            gap: 28px;
            margin-left: auto
        }

        .nl a {
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 500;
            color: rgba(255, 255, 255, .85);
            transition: color .2s
        }

        .nb.sc .nl a {
            color: var(--muted)
        }

        .nl a:hover,
        .nb.sc .nl a:hover {
            color: var(--p)
        }

        .na {
            display: flex;
            gap: 9px
        }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 13.5px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all .2s;
            font-family: inherit
        }

        .bp {
            background: var(--p);
            color: #fff
        }

        .bp:hover {
            background: var(--pd);
            transform: translateY(-1px)
        }

        .bo {
            border: 1.5px solid rgba(255, 255, 255, .4);
            color: #fff;
            background: transparent
        }

        .nb.sc .bo {
            border-color: var(--border);
            color: var(--text)
        }

        .bo:hover {
            background: rgba(255, 255, 255, .1)
        }

        .blg {
            padding: 13px 26px;
            border-radius: 12px;
            font-size: 15px
        }

        .bxl {
            padding: 15px 34px;
            border-radius: 13px;
            font-size: 16px
        }

        .bw {
            background: #fff;
            color: var(--p)
        }

        .bw:hover {
            background: var(--pl)
        }

        .bwo {
            border: 2px solid #fff;
            color: #fff;
            background: transparent
        }

        .bwo:hover {
            background: rgba(255, 255, 255, .1)
        }

        .ham {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            padding: 4px;
            flex-direction: column;
            gap: 4px
        }

        .ham span {
            display: block;
            width: 22px;
            height: 2px;
            background: #fff;
            border-radius: 2px;
            transition: .3s
        }

        .nb.sc .ham span {
            background: var(--text)
        }

        /* HERO */
        .hero {
            min-height: 100vh;
            background: linear-gradient(135deg, #1A1A2E 0%, #16213E 45%, #0F3460 100%);
            display: flex;
            align-items: center;
            padding-top: 80px;
            position: relative;
            overflow: hidden
        }

        .h-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(80px);
            opacity: .12
        }

        .hb1 {
            width: 600px;
            height: 600px;
            background: var(--p);
            top: -150px;
            right: -150px
        }

        .hb2 {
            width: 500px;
            height: 500px;
            background: var(--info);
            bottom: -150px;
            left: -150px
        }

        .hi {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 80px;
            align-items: center;
            position: relative;
            z-index: 1
        }

        .h-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 107, 53, .18);
            border: 1px solid rgba(255, 107, 53, .35);
            color: #FF8C61;
            font-size: 12.5px;
            font-weight: 600;
            padding: 6px 14px;
            border-radius: 99px;
            margin-bottom: 20px
        }

        .h1 {
            font-size: clamp(34px, 5vw, 58px);
            font-weight: 900;
            line-height: 1.1;
            color: #fff;
            margin-bottom: 18px;
            letter-spacing: -.02em
        }

        .h1 span {
            color: var(--p)
        }

        .h-sub {
            font-size: 17px;
            color: rgba(255, 255, 255, .7);
            line-height: 1.7;
            margin-bottom: 36px
        }

        .h-acts {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 44px
        }

        .h-stores {
            display: flex;
            gap: 12px;
            flex-wrap: wrap
        }

        .sb {
            display: flex;
            align-items: center;
            gap: 10px;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .15);
            border-radius: 12px;
            padding: 11px 18px;
            text-decoration: none;
            color: #fff;
            transition: all .2s
        }

        .sb:hover {
            background: rgba(255, 255, 255, .14);
            transform: translateY(-2px)
        }

        .sb i {
            font-size: 22px
        }

        .sb-t {
            line-height: 1.2
        }

        .sb-t span {
            display: block;
            font-size: 10px;
            opacity: .7
        }

        .sb-t strong {
            font-size: 13.5px;
            font-weight: 700
        }

        /* Phone */
        .hv {
            display: flex;
            justify-content: center;
            align-items: center
        }

        .pw {
            position: relative;
            display: flex;
            justify-content: center
        }

        .pm {
            width: 255px;
            height: 510px;
            background: linear-gradient(145deg, #2D2D44, #1A1A2E);
            border-radius: 38px;
            border: 7px solid rgba(255, 255, 255, .1);
            box-shadow: 0 40px 80px rgba(0, 0, 0, .5), inset 0 1px 0 rgba(255, 255, 255, .08);
            overflow: hidden;
            display: flex;
            flex-direction: column
        }

        .ps {
            flex: 1;
            background: #F8FAFC;
            overflow: hidden;
            position: relative
        }

        .pn {
            width: 76px;
            height: 20px;
            background: #1A1A2E;
            border-radius: 0 0 12px 12px;
            position: absolute;
            top: 0;
            left: 50%;
            transform: translateX(-50%);
            z-index: 10
        }

        .ap {
            height: 100%;
            display: flex;
            flex-direction: column
        }

        .apt {
            padding: 26px 12px 10px;
            background: linear-gradient(135deg, #FF6B35, #FF9A6C)
        }

        .apt .ag {
            font-size: 9.5px;
            color: rgba(255, 255, 255, .8)
        }

        .apt .an {
            font-size: 14px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 8px
        }

        .asr {
            background: rgba(255, 255, 255, .22);
            border-radius: 7px;
            padding: 5px 9px;
            display: flex;
            align-items: center;
            gap: 5px
        }

        .asr i {
            color: rgba(255, 255, 255, .8);
            font-size: 9px
        }

        .asr span {
            font-size: 8.5px;
            color: rgba(255, 255, 255, .7)
        }

        .ab {
            flex: 1;
            padding: 9px;
            background: #F8FAFC;
            overflow: hidden
        }

        .ast {
            font-size: 9px;
            font-weight: 700;
            color: #1E293B;
            margin: 7px 0 5px
        }

        .acs {
            display: flex;
            gap: 5px;
            margin-bottom: 9px;
            overflow: hidden
        }

        .ac {
            background: #fff;
            border-radius: 7px;
            padding: 7px;
            border: 1px solid #E2E8F0;
            flex-shrink: 0;
            width: 96px
        }

        .aci {
            width: 22px;
            height: 22px;
            border-radius: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 10px;
            margin-bottom: 4px
        }

        .acn {
            font-size: 7.5px;
            font-weight: 700;
            color: #1E293B
        }

        .acd {
            font-size: 6.5px;
            color: #64748B
        }

        .acp {
            display: flex;
            gap: 3px;
            margin-top: 3px
        }

        .apb {
            padding: 2px 4px;
            border-radius: 3px;
            font-size: 6.5px;
            font-weight: 700
        }

        .abn {
            background: #fff;
            border-top: 1px solid #E2E8F0;
            display: flex;
            padding: 5px 0
        }

        .ani {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 2px;
            font-size: 6.5px;
            color: #94A3B8
        }

        .ani.act {
            color: #FF6B35
        }

        .ani i {
            font-size: 11px
        }

        /* Floating badges */
        .fb {
            position: absolute;
            background: #fff;
            border-radius: 11px;
            padding: 9px 13px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .14);
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
            animation: fl 3s ease-in-out infinite
        }

        .fb1 {
            top: 55px;
            right: -35px;
            animation-delay: 0s
        }

        .fb2 {
            bottom: 110px;
            left: -45px;
            animation-delay: 1.5s
        }

        .fb3 {
            top: 195px;
            right: -55px;
            animation-delay: .75s
        }

        @keyframes fl {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-8px)
            }
        }

        .fi {
            width: 30px;
            height: 30px;
            border-radius: 7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px
        }

        .ft .fl {
            font-size: 9.5px;
            color: #64748B;
            display: block
        }

        .ft .fv {
            font-size: 12.5px;
            font-weight: 700;
            color: #1E293B;
            display: block
        }

        /* STATS */
        .sb-band {
            background: var(--p);
            padding: 44px 0
        }

        .si {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 40px;
            text-align: center
        }

        .sv {
            font-size: 38px;
            font-weight: 900;
            color: #fff;
            line-height: 1
        }

        .sl {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .75);
            margin-top: 5px
        }

        /* SECTIONS */
        section {
            padding: 100px 0
        }

        .ct {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px
        }

        .sbg {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            background: var(--pl);
            color: var(--p);
            font-size: 11.5px;
            font-weight: 700;
            padding: 5px 12px;
            border-radius: 99px;
            margin-bottom: 15px;
            letter-spacing: .05em;
            text-transform: uppercase
        }

        .stl {
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 900;
            color: var(--text);
            line-height: 1.15;
            margin-bottom: 14px;
            letter-spacing: -.02em
        }

        .stl span {
            color: var(--p)
        }

        .ss {
            font-size: 16px;
            color: var(--muted);
            line-height: 1.7;
            max-width: 550px
        }

        .tc {
            text-align: center
        }

        .tc .ss {
            margin: 0 auto
        }

        /* FEATURES */
        .fg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 60px
        }

        .fc {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 28px;
            transition: all .3s;
            position: relative;
            overflow: hidden
        }

        .fc::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--p), transparent);
            transform: scaleX(0);
            transform-origin: left;
            transition: .3s
        }

        .fc:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .07);
            border-color: var(--p)
        }

        .fc:hover::before {
            transform: scaleX(1)
        }

        .fic {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-bottom: 18px
        }

        .ftl {
            font-size: 17px;
            font-weight: 700;
            margin-bottom: 9px
        }

        .fd {
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.7
        }

        /* HOW */
        .how-bg {
            background: linear-gradient(135deg, #1A1A2E, #16213E)
        }

        .sg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 36px;
            margin-top: 60px;
            position: relative
        }

        .sg::before {
            content: '';
            position: absolute;
            top: 40px;
            left: calc(16.66% + 20px);
            right: calc(16.66% + 20px);
            height: 2px;
            background: rgba(255, 107, 53, .3)
        }

        .sc2 {
            text-align: center
        }

        .sn {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            background: rgba(255, 107, 53, .14);
            border: 2px solid rgba(255, 107, 53, .35);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            font-weight: 900;
            color: var(--p);
            margin: 0 auto 18px;
            position: relative;
            z-index: 1
        }

        .si2 {
            font-size: 26px;
            display: block;
            margin-bottom: 7px
        }

        .stitle {
            font-size: 17px;
            font-weight: 700;
            color: #fff;
            margin-bottom: 9px
        }

        .sdesc {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .6);
            line-height: 1.7
        }

        /* SCREENS */
        .scr-bg {
            background: var(--bg)
        }

        .sc-grid {
            display: flex;
            gap: 18px;
            margin-top: 44px;
            overflow-x: auto;
            padding-bottom: 20px;
            scrollbar-width: none
        }

        .sc-grid::-webkit-scrollbar {
            display: none
        }

        .sci {
            flex-shrink: 0;
            width: 195px;
            background: #fff;
            border-radius: 18px;
            border: 1px solid var(--border);
            padding: 14px;
            text-align: center;
            transition: all .3s;
            cursor: pointer
        }

        .sci:hover {
            transform: translateY(-7px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, .09)
        }

        .scp {
            height: 310px;
            border-radius: 12px;
            margin-bottom: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px
        }

        .scl {
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text)
        }

        /* PLANS */
        .plbg {
            background: #fff
        }

        .plg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 60px
        }

        .plc {
            border-radius: 22px;
            padding: 34px;
            border: 2px solid var(--border);
            transition: all .3s;
            position: relative
        }

        .plc.ft {
            border-color: var(--p);
            background: linear-gradient(135deg, #1A1A2E, #16213E);
            color: #fff;
            transform: scale(1.04)
        }

        .plbadge {
            position: absolute;
            top: -13px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--p);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
            padding: 4px 16px;
            border-radius: 99px
        }

        .pln {
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .08em;
            margin-bottom: 11px
        }

        .pln.mt {
            color: var(--muted)
        }

        .pln.pt {
            color: var(--p)
        }

        .plp {
            font-size: 38px;
            font-weight: 900;
            line-height: 1;
            margin-bottom: 3px
        }

        .plp span {
            font-size: 15px;
            font-weight: 500
        }

        .plper {
            font-size: 12.5px;
            color: var(--muted);
            margin-bottom: 26px
        }

        .plc.ft .plper {
            color: rgba(255, 255, 255, .6)
        }

        .plf {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 11px;
            margin-bottom: 26px
        }

        .plf li {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 13.5px
        }

        .ck {
            color: var(--ok);
            font-size: 15px
        }

        .cx {
            color: #CBD5E1;
            font-size: 15px
        }

        .plc.ft .plf li {
            color: rgba(255, 255, 255, .85)
        }

        /* TESTIMONIALS */
        .tb {
            background: var(--bg)
        }

        .tg {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 22px;
            margin-top: 60px
        }

        .tc2 {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 26px;
            transition: all .3s
        }

        .tc2:hover {
            box-shadow: 0 10px 30px rgba(0, 0, 0, .07);
            transform: translateY(-4px)
        }

        .ts {
            color: #F59E0B;
            margin-bottom: 13px;
            letter-spacing: 2px;
            font-size: 15px
        }

        .tt {
            font-size: 14.5px;
            color: var(--text);
            line-height: 1.7;
            margin-bottom: 18px;
            font-style: italic
        }

        .ta {
            display: flex;
            align-items: center;
            gap: 11px
        }

        .tav {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            font-weight: 700;
            color: #fff;
            flex-shrink: 0
        }

        .tn {
            font-weight: 700;
            font-size: 13.5px
        }

        .tr {
            font-size: 11.5px;
            color: var(--muted)
        }

        /* PARTNERS CTA */
        .pcta {
            background: linear-gradient(135deg, var(--p), var(--pd));
            padding: 100px 0
        }

        .pi {
            max-width: 880px;
            margin: 0 auto;
            padding: 0 24px;
            text-align: center
        }

        .pi h2 {
            font-size: clamp(26px, 4vw, 42px);
            font-weight: 900;
            color: #fff;
            margin-bottom: 15px
        }

        .pi p {
            font-size: 16px;
            color: rgba(255, 255, 255, .8);
            margin-bottom: 38px;
            line-height: 1.7
        }

        .pb {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap
        }

        .pl2 {
            display: flex;
            gap: 28px;
            justify-content: center;
            margin-top: 56px;
            flex-wrap: wrap;
            align-items: center
        }

        .plo {
            background: rgba(255, 255, 255, .14);
            border: 1px solid rgba(255, 255, 255, .25);
            border-radius: 11px;
            padding: 11px 22px;
            color: #fff;
            font-size: 13.5px;
            font-weight: 700
        }

        /* FAQ */
        .fq {
            background: #fff
        }

        .fqg {
            max-width: 700px;
            margin: 60px auto 0
        }

        .fqi {
            border-bottom: 1px solid var(--border);
            padding: 19px 0
        }

        .fqq {
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            font-weight: 600;
            font-size: 14.5px;
            gap: 16px
        }

        .fqq i {
            color: var(--p);
            transition: transform .3s;
            flex-shrink: 0
        }

        .fqa {
            max-height: 0;
            overflow: hidden;
            font-size: 13.5px;
            color: var(--muted);
            line-height: 1.7;
            transition: max-height .3s, padding .3s
        }

        .fqi.op .fqq i {
            transform: rotate(45deg)
        }

        .fqi.op .fqa {
            max-height: 200px;
            padding-top: 13px
        }

        /* FOOTER */
        .ft2 {
            background: var(--s);
            color: #fff;
            padding: 80px 0 40px
        }

        .fi2 {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 56px
        }

        .fb2 p {
            font-size: 13.5px;
            color: rgba(255, 255, 255, .5);
            line-height: 1.7;
            margin: 15px 0 22px
        }

        .fso {
            display: flex;
            gap: 10px
        }

        .fsb {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, .08);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, .6);
            text-decoration: none;
            transition: all .2s;
            font-size: 14px
        }

        .fsb:hover {
            background: var(--p);
            color: #fff
        }

        .fc2 h4 {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, .4);
            margin-bottom: 18px
        }

        .fc2 ul {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 9px
        }

        .fc2 ul li a {
            color: rgba(255, 255, 255, .6);
            text-decoration: none;
            font-size: 13.5px;
            transition: color .2s
        }

        .fc2 ul li a:hover {
            color: var(--p)
        }

        .fbot {
            max-width: 1200px;
            margin: 44px auto 0;
            padding: 22px 24px 0;
            border-top: 1px solid rgba(255, 255, 255, .08);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px
        }

        .fbot p {
            font-size: 12.5px;
            color: rgba(255, 255, 255, .32)
        }

        /* MOBILE MENU */
        .mm {
            display: none;
            position: fixed;
            inset: 0;
            background: var(--s);
            z-index: 999;
            flex-direction: column;
            padding: 100px 30px 40px;
            gap: 0
        }

        .mm.op {
            display: flex
        }

        .mm a {
            text-decoration: none;
            color: #fff;
            font-size: 20px;
            font-weight: 600;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, .08)
        }

        /* RESPONSIVE */
        @media(max-width:1024px) {
            .hi {
                grid-template-columns: 1fr;
                text-align: center;
                gap: 50px
            }

            .hv {
                order: -1
            }

            .h-acts,
            .h-stores {
                justify-content: center
            }

            .fg {
                grid-template-columns: repeat(2, 1fr)
            }

            .plg {
                grid-template-columns: 1fr;
                max-width: 380px;
                margin-left: auto;
                margin-right: auto
            }

            .plc.ft {
                transform: scale(1)
            }

            .tg {
                grid-template-columns: 1fr
            }

            .fi2 {
                grid-template-columns: 1fr 1fr
            }
        }

        @media(max-width:768px) {

            .nl,
            .na {
                display: none
            }

            .ham {
                display: flex;
                margin-left: auto
            }

            .fg {
                grid-template-columns: 1fr
            }

            .sg {
                grid-template-columns: 1fr
            }

            .sg::before {
                display: none
            }

            .si {
                grid-template-columns: repeat(2, 1fr);
                gap: 24px
            }

            .fi2 {
                grid-template-columns: 1fr;
                gap: 36px
            }

            .fb1,
            .fb2,
            .fb3 {
                display: none
            }
        }
    </style>
</head>

<body>

    @include('header')

    <!-- HERO -->
    <section class="hero">
        <div class="h-blob hb1"></div>
        <div class="h-blob hb2"></div>
        <div class="hi">
            <div>
                <div class="h-badge"><i class="fa-solid fa-star"></i> #1 Application automobile en Côte d'Ivoire</div>
                <h1 class="h1">Trouvez la <span>meilleure station</span> autour de vous</h1>
                <p class="h-sub">Comparez les prix du carburant en temps réel, localisez les garages, gérez vos
                    documents de véhicule — tout en un seul endroit.</p>
                <div class="h-acts">
                    {{-- <a href="#" class="btn bp bxl"><i class="fa-solid fa-play"></i> Commencer gratuitement</a> --}}
                    <a href="#how" class="btn bo bxl"><i class="fa-solid fa-circle-play"></i> Voir comment ça
                        marche</a>
                </div>
                <div class="h-stores">
                    <a href="#" class="sb"><i class="fa-brands fa-google-play"></i>
                        <div class="sb-t"><span>Disponible sur</span><strong>Google Play</strong></div>
                    </a>
                    <a href="#" class="sb"><i class="fa-brands fa-apple"></i>
                        <div class="sb-t"><span>Télécharger sur</span><strong>App Store</strong></div>
                    </a>
                </div>
            </div>
            <!-- Remplacez le div class="hv" dans votre section hero par ce code -->

            <div class="hv">
                <div class="pw">
                    <div class="pm">
                        <div class="ps">
                            <div class="pn"></div>
                            <div class="ap">

                                <!-- ── Header ── -->
                                <div class="apt">
                                    <div style="display:flex;justify-content:space-between;align-items:flex-start">
                                        <div>
                                            <div class="ag">Bonjour 👋</div>
                                            <div class="an">Kouassi Aya</div>
                                        </div>
                                        <div style="position:relative">
                                            <div
                                                style="width:26px;height:26px;background:rgba(255,255,255,.2);border-radius:50%;display:flex;align-items:center;justify-content:center">
                                                <i class="fa-solid fa-bell" style="color:#fff;font-size:11px"></i>
                                            </div>
                                            <div
                                                style="position:absolute;top:-2px;right:-2px;width:10px;height:10px;background:#EF4444;border-radius:50%;border:1.5px solid #FF6B35;display:flex;align-items:center;justify-content:center;font-size:5px;color:#fff;font-weight:700">
                                                3</div>
                                        </div>
                                    </div>
                                </div>

                                <!-- ── Scrollable body ── -->
                                <div class="ab" style="overflow:hidden;padding:7px 8px">

                                    <!-- Bannière -->
                                    <div
                                        style="background:linear-gradient(135deg,#27AE60,#2ECC71);border-radius:9px;padding:10px 11px;margin-bottom:8px">
                                        <div style="font-size:8px;font-weight:700;color:#fff;margin-bottom:2px">Nouveau
                                            : Garages certifiés</div>
                                        <div style="font-size:7px;color:rgba(255,255,255,.8)">Des professionnels
                                            vérifiés pour votre auto</div>
                                        <div style="display:flex;justify-content:center;gap:3px;margin-top:6px">
                                            <div
                                                style="width:12px;height:3px;background:rgba(255,255,255,.4);border-radius:2px">
                                            </div>
                                            <div
                                                style="width:12px;height:3px;background:rgba(255,255,255,.4);border-radius:2px">
                                            </div>
                                            <div style="width:16px;height:3px;background:#fff;border-radius:2px"></div>
                                        </div>
                                    </div>

                                    <!-- Carte véhicule -->
                                    <div
                                        style="background:#fff;border-radius:9px;padding:8px 9px;margin-bottom:8px;border:1px solid #F0F0F0">
                                        <div style="display:flex;align-items:center;gap:6px;margin-bottom:6px">
                                            <div
                                                style="width:26px;height:26px;background:#1E293B;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                                <i class="fa-solid fa-car" style="color:#fff;font-size:10px"></i>
                                            </div>
                                            <div style="flex:1">
                                                <div style="font-size:8px;font-weight:700;color:#1E293B">Toyota Corolla
                                                </div>
                                                <div style="font-size:6.5px;color:#94A3B8">AB 1234 CI • 45 000 km</div>
                                            </div>
                                            <div
                                                style="background:#FFF0E8;border-radius:5px;padding:2px 5px;font-size:6px;font-weight:700;color:#FF6B35">
                                                Principal</div>
                                        </div>
                                        <div
                                            style="background:#FFF5F5;border-radius:5px;padding:4px 7px;display:flex;align-items:center;gap:4px">
                                            <i class="fa-solid fa-triangle-exclamation"
                                                style="color:#EF4444;font-size:8px"></i>
                                            <span style="font-size:7px;color:#EF4444;font-weight:500">1 document à
                                                renouveler</span>
                                        </div>
                                    </div>

                                    <!-- Rappels urgents -->
                                    <div style="font-size:8px;font-weight:700;color:#1E293B;margin-bottom:5px">Rappels
                                        urgents</div>
                                    <div style="display:flex;flex-direction:column;gap:4px;margin-bottom:8px">
                                        <div
                                            style="background:#FFF8F0;border-radius:7px;padding:6px 8px;display:flex;align-items:center;gap:6px">
                                            <i class="fa-solid fa-bell"
                                                style="color:#FF6B35;font-size:8px;flex-shrink:0"></i>
                                            <div>
                                                <div style="font-size:7px;font-weight:600;color:#1E293B">Renouvellement
                                                    assurance - Corolla</div>
                                                <div style="font-size:6.5px;color:#94A3B8">15/04/2026</div>
                                            </div>
                                        </div>
                                        <div
                                            style="background:#FFF8F0;border-radius:7px;padding:6px 8px;display:flex;align-items:center;gap:6px">
                                            <i class="fa-solid fa-bell"
                                                style="color:#FF6B35;font-size:8px;flex-shrink:0"></i>
                                            <div>
                                                <div style="font-size:7px;font-weight:600;color:#1E293B">Vidange à 47
                                                    000 km</div>
                                                <div style="font-size:6.5px;color:#94A3B8">20/04/2026</div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Actions rapides -->
                                    <div style="font-size:8px;font-weight:700;color:#1E293B;margin-bottom:5px">Actions
                                        rapides</div>
                                    <div
                                        style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px;margin-bottom:8px">
                                        <!-- Plein -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#FFF0E8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-gas-pump" style="color:#FF6B35;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Plein</div>
                                        </div>
                                        <!-- Entretien -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#EDE9FE;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-wrench" style="color:#8B5CF6;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Entretien</div>
                                        </div>
                                        <!-- Documents -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#FEF3C7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-file-lines"
                                                    style="color:#F59E0B;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Documents</div>
                                        </div>
                                        <!-- Stations -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#D1FAE5;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-location-dot"
                                                    style="color:#10B981;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Stations</div>
                                        </div>
                                        <!-- Garages -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#F1F5F9;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-gear" style="color:#64748B;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Garages</div>
                                        </div>
                                        <!-- Conseils -->
                                        <div
                                            style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                            <div
                                                style="width:22px;height:22px;background:#FFF0E8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 3px">
                                                <i class="fa-solid fa-book-open"
                                                    style="color:#FF6B35;font-size:9px"></i>
                                            </div>
                                            <div style="font-size:6.5px;font-weight:600">Conseils</div>
                                        </div>
                                    </div>

                                    <!-- Stations proches -->
                                    <div
                                        style="display:flex;justify-content:space-between;align-items:center;margin-bottom:5px">
                                        <div style="font-size:8px;font-weight:700;color:#1E293B">Stations proches</div>
                                        <div style="font-size:6.5px;color:#FF6B35;font-weight:600">Voir tout</div>
                                    </div>
                                    <div style="display:flex;gap:5px">
                                        <!-- Station 1 -->
                                        <div
                                            style="flex:1;background:#fff;border-radius:8px;border:1px solid #F0F0F0;overflow:hidden">
                                            <div
                                                style="height:38px;background:#F1F5F9;display:flex;align-items:center;justify-content:center">
                                                <i class="fa-solid fa-location-dot"
                                                    style="color:#94A3B8;font-size:14px"></i>
                                            </div>
                                            <div style="padding:5px 6px">
                                                <div
                                                    style="font-size:7px;font-weight:700;color:#1E293B;margin-bottom:1px">
                                                    Total Cocody</div>
                                                <div style="font-size:6px;color:#94A3B8;margin-bottom:4px">Bd des
                                                    Martyrs</div>
                                                <div
                                                    style="display:flex;justify-content:space-between;align-items:center">
                                                    <div style="font-size:7.5px;font-weight:700;color:#27AE60">615 F/L
                                                    </div>
                                                    <div style="display:flex;align-items:center;gap:1px">
                                                        <i class="fa-solid fa-star"
                                                            style="color:#F59E0B;font-size:6px"></i>
                                                        <span style="font-size:6px;font-weight:600">4.2</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- Station 2 -->
                                        <div
                                            style="flex:1;background:#fff;border-radius:8px;border:1px solid #F0F0F0;overflow:hidden">
                                            <div
                                                style="height:38px;background:#F1F5F9;display:flex;align-items:center;justify-content:center">
                                                <i class="fa-solid fa-location-dot"
                                                    style="color:#94A3B8;font-size:14px"></i>
                                            </div>
                                            <div style="padding:5px 6px">
                                                <div
                                                    style="font-size:7px;font-weight:700;color:#1E293B;margin-bottom:1px">
                                                    Shell Plateau</div>
                                                <div style="font-size:6px;color:#94A3B8;margin-bottom:4px">Av. Franchet
                                                </div>
                                                <div
                                                    style="display:flex;justify-content:space-between;align-items:center">
                                                    <div style="font-size:7.5px;font-weight:700;color:#27AE60">620 F/L
                                                    </div>
                                                    <div style="display:flex;align-items:center;gap:1px">
                                                        <i class="fa-solid fa-star"
                                                            style="color:#F59E0B;font-size:6px"></i>
                                                        <span style="font-size:6px;font-weight:600">3.8</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div><!-- end .ab -->

                                <!-- ── Bottom Nav ── -->
                                <div class="abn" style="border-top:1px solid #F0F0F0;padding:5px 0">
                                    <div class="ani act" style="font-size:5.5px">
                                        <i class="fa-solid fa-house"></i><span>Accueil</span>
                                    </div>
                                    <div class="ani" style="font-size:5.5px">
                                        <i class="fa-solid fa-map"></i><span>Carte</span>
                                    </div>
                                    <div class="ani" style="font-size:5.5px">
                                        <i class="fa-solid fa-car"></i><span>Véhicules</span>
                                    </div>
                                    <div class="ani" style="font-size:5.5px">
                                        <i class="fa-solid fa-gas-pump"></i><span>Stations</span>
                                    </div>
                                    <div class="ani" style="font-size:5.5px">
                                        <i class="fa-solid fa-user"></i><span>Profil</span>
                                    </div>
                                </div>

                            </div><!-- end .ap -->
                        </div><!-- end .ps -->
                    </div><!-- end .pm -->

                    <!-- Floating badges (inchangés) -->
                    <div class="fb fb1">
                        <div class="fi" style="background:#D1FAE5">💰</div>
                        <div class="ft">
                            <span class="fl">Économies ce mois</span>
                            <span class="fv">12 400 FCFA</span>
                        </div>
                    </div>
                    <div class="fb fb2">
                        <div class="fi" style="background:#DBEAFE">📍</div>
                        <div class="ft">
                            <span class="fl">Stations proches</span>
                            <span class="fv">24 autour de vous</span>
                        </div>
                    </div>
                    <div class="fb fb3">
                        <div class="fi" style="background:#FEF3C7">⭐</div>
                        <div class="ft">
                            <span class="fl">Note moyenne</span>
                            <span class="fv">4.7 / 5</span>
                        </div>
                    </div>

                </div><!-- end .pw -->
            </div><!-- end .hv -->
        </div>
    </section>

    <!-- STATS -->
    <div class="sb-band">
        <div class="si">
            <div>
                <div class="sv" data-target="50000">0</div>
                <div class="sl">Téléchargements</div>
            </div>
            <div>
                <div class="sv" data-target="240">0</div>
                <div class="sl">Stations partenaires</div>
            </div>
            <div>
                <div class="sv" data-target="450">0</div>
                <div class="sl">Garages référencés</div>
            </div>
            <div>
                <div class="sv" data-target="8">0</div>
                <div class="sl">Villes couvertes</div>
            </div>
        </div>
    </div>

    <!-- FEATURES -->
    <section id="feat">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-star"></i> Fonctionnalités</div>
                <h2 class="stl">Tout ce dont vous avez<br><span>besoin pour rouler serein</span></h2>
                <p class="ss">Une application pensée pour les automobilistes ivoiriens, avec tous les outils utiles
                    au quotidien.</p>
            </div>
            <div class="fg">
                <div class="fc">
                    <div class="fic" style="background:#FFF0EB"><i class="fa-solid fa-gas-pump"
                            style="color:#FF6B35"></i></div>
                    <div class="ftl">Prix carburant temps réel</div>
                    <div class="fd">Comparez l'essence et le gasoil dans les stations autour de vous. Économisez
                        sur chaque plein grâce aux alertes prix personnalisées.</div>
                </div>
                <div class="fc">
                    <div class="fic" style="background:#DBEAFE"><i class="fa-solid fa-map-location-dot"
                            style="color:#3B82F6"></i></div>
                    <div class="ftl">Carte interactive</div>
                    <div class="fd">Localisez les stations et garages sur une carte avec filtres par distance, type
                        de service et disponibilité en temps réel.</div>
                </div>
                <div class="fc">
                    <div class="fic" style="background:#EDE9FE"><i class="fa-solid fa-wrench"
                            style="color:#8B5CF6"></i></div>
                    <div class="ftl">Garages & services</div>
                    <div class="fd">Trouvez les meilleurs garages, centres de vidange, lavages auto et dépanneurs.
                        Urgence 24h/24 disponible.</div>
                </div>
                <div class="fc">
                    <div class="fic" style="background:#D1FAE5"><i class="fa-solid fa-file-shield"
                            style="color:#10B981"></i></div>
                    <div class="ftl">Carnet de documents</div>
                    <div class="fd">Stockez assurance, carte grise, visite technique. Recevez des alertes
                        automatiques avant les expirations.</div>
                </div>
                <div class="fc">
                    <div class="fic" style="background:#FEF3C7"><i class="fa-solid fa-screwdriver-wrench"
                            style="color:#F59E0B"></i></div>
                    <div class="ftl">Carnet d'entretien</div>
                    <div class="fd">Historique complet de vos vidanges, freins, pneus et révisions. Ne ratez plus
                        aucune maintenance.</div>
                </div>
                <div class="fc">
                    <div class="fic" style="background:#FEE2E2"><i class="fa-solid fa-chart-line"
                            style="color:#EF4444"></i></div>
                    <div class="ftl">Statistiques carburant</div>
                    <div class="fd">Analysez votre consommation mensuelle, calculez vos dépenses et optimisez votre
                        budget carburant.</div>
                </div>
            </div>
        </div>
    </section>

    <!-- HOW -->
    <section id="how" class="how-bg">
        <div class="ct">
            <div class="tc">
                <div class="sbg" style="background:rgba(255,107,53,.15);color:#FF8C61"><i
                        class="fa-solid fa-circle-play"></i> Comment ça marche</div>
                <h2 class="stl" style="color:#fff">Démarrez en <span>3 étapes</span> simples</h2>
                <p class="ss" style="color:rgba(255,255,255,.65);margin:0 auto">Pas de mot de passe, pas d'email —
                    juste votre numéro de téléphone.</p>
            </div>
            <div class="sg">
                <div class="sc2">
                    <div class="sn">1</div><span class="si2">📱</span>
                    <div class="stitle">Téléchargez l'app</div>
                    <div class="sdesc">Disponible sur Google Play et l'App Store. Gratuit, rapide à installer, léger.
                    </div>
                </div>
                <div class="sc2">
                    <div class="sn">2</div><span class="si2">🔐</span>
                    <div class="stitle">Connexion par SMS</div>
                    <div class="sdesc">Entrez votre numéro, recevez un code SMS à 6 chiffres. Connexion en 10
                        secondes.</div>
                </div>
                <div class="sc2">
                    <div class="sn">3</div><span class="si2">🚗</span>
                    <div class="stitle">Roulez serein</div>
                    <div class="sdesc">Trouvez les meilleures stations, gérez vos documents, recevez des alertes.
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- SCREENS -->
    <!-- SCREENS — Remplacez toute la section .scr-bg par ce code -->
    <section class="scr-bg">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-mobile-screen"></i> Aperçu</div>
                <h2 class="stl">Une interface <span>pensée pour vous</span></h2>
            </div>
            <div class="sc-grid">

                <!-- ════════════════════════════════
           1. ACCUEIL
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#F8FAFC;padding:0;overflow:hidden;position:relative;display:flex;flex-direction:column">
                        <!-- header -->
                        <div style="background:linear-gradient(135deg,#FF6B35,#FF9A6C);padding:10px 10px 8px">
                            <div style="font-size:7px;color:rgba(255,255,255,.8)">Bonjour 👋</div>
                            <div style="font-size:10px;font-weight:800;color:#fff;margin-bottom:6px">Kouassi Aya</div>
                        </div>
                        <div style="flex:1;padding:7px;overflow:hidden;display:flex;flex-direction:column;gap:5px">
                            <!-- bannière verte -->
                            <div
                                style="background:linear-gradient(135deg,#27AE60,#2ECC71);border-radius:7px;padding:7px 8px">
                                <div style="font-size:6.5px;font-weight:700;color:#fff">Nouveau : Garages certifiés
                                </div>
                                <div style="font-size:5.5px;color:rgba(255,255,255,.8)">Des professionnels vérifiés
                                </div>
                            </div>
                            <!-- carte véhicule -->
                            <div style="background:#fff;border-radius:7px;padding:6px 7px;border:1px solid #F0F0F0">
                                <div style="display:flex;align-items:center;gap:5px;margin-bottom:5px">
                                    <div
                                        style="width:20px;height:20px;background:#1E293B;border-radius:5px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-car" style="color:#fff;font-size:8px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7px;font-weight:700">Toyota Corolla</div>
                                        <div style="font-size:5.5px;color:#94A3B8">AB 1234 CI • 45 000 km</div>
                                    </div>
                                    <div
                                        style="background:#FFF0E8;border-radius:4px;padding:1px 4px;font-size:5.5px;font-weight:700;color:#FF6B35">
                                        Principal</div>
                                </div>
                                <div
                                    style="background:#FFF5F5;border-radius:4px;padding:3px 5px;display:flex;align-items:center;gap:3px">
                                    <i class="fa-solid fa-triangle-exclamation"
                                        style="color:#EF4444;font-size:6px"></i>
                                    <span style="font-size:5.5px;color:#EF4444">1 document à renouveler</span>
                                </div>
                            </div>
                            <!-- actions rapides -->
                            <div style="font-size:6.5px;font-weight:700;color:#1E293B">Actions rapides</div>
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:3px">
                                <div
                                    style="background:#fff;border-radius:5px;padding:5px 3px;text-align:center;border:1px solid #F0F0F0">
                                    <div
                                        style="width:16px;height:16px;background:#FFF0E8;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 2px">
                                        <i class="fa-solid fa-gas-pump" style="color:#FF6B35;font-size:7px"></i></div>
                                    <div style="font-size:5.5px;font-weight:600">Plein</div>
                                </div>
                                <div
                                    style="background:#fff;border-radius:5px;padding:5px 3px;text-align:center;border:1px solid #F0F0F0">
                                    <div
                                        style="width:16px;height:16px;background:#EDE9FE;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 2px">
                                        <i class="fa-solid fa-wrench" style="color:#8B5CF6;font-size:7px"></i></div>
                                    <div style="font-size:5.5px;font-weight:600">Entretien</div>
                                </div>
                                <div
                                    style="background:#fff;border-radius:5px;padding:5px 3px;text-align:center;border:1px solid #F0F0F0">
                                    <div
                                        style="width:16px;height:16px;background:#FEF3C7;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 2px">
                                        <i class="fa-solid fa-file-lines" style="color:#F59E0B;font-size:7px"></i>
                                    </div>
                                    <div style="font-size:5.5px;font-weight:600">Documents</div>
                                </div>
                            </div>
                        </div>
                        <!-- bottom nav -->
                        <div style="background:#fff;border-top:1px solid #F0F0F0;display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Accueil</div>
                </div>

                <!-- ════════════════════════════════
           2. CARTE INTERACTIVE
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#1A1A2E;padding:0;overflow:hidden;position:relative;display:flex;flex-direction:column">
                        <!-- map bg simulation -->
                        <div
                            style="flex:1;position:relative;background:linear-gradient(160deg,#1a2535 0%,#162030 60%,#1d2d3e 100%)">
                            <!-- grid lines for map feel -->
                            <div style="position:absolute;inset:0;opacity:.15">
                                <div style="position:absolute;top:30%;left:0;right:0;height:1px;background:#4FC3F7">
                                </div>
                                <div style="position:absolute;top:55%;left:0;right:0;height:1px;background:#4FC3F7">
                                </div>
                                <div style="position:absolute;top:75%;left:0;right:0;height:1px;background:#4FC3F7">
                                </div>
                                <div style="position:absolute;top:0;bottom:0;left:25%;width:1px;background:#4FC3F7">
                                </div>
                                <div style="position:absolute;top:0;bottom:0;left:55%;width:1px;background:#4FC3F7">
                                </div>
                                <div style="position:absolute;top:0;bottom:0;left:78%;width:1px;background:#4FC3F7">
                                </div>
                            </div>
                            <!-- roads -->
                            <div
                                style="position:absolute;top:54%;left:0;right:0;height:5px;background:rgba(79,195,247,.18);border-top:1px solid rgba(79,195,247,.3)">
                            </div>
                            <div
                                style="position:absolute;top:0;bottom:0;left:54%;width:5px;background:rgba(79,195,247,.18);border-left:1px solid rgba(79,195,247,.3)">
                            </div>
                            <!-- search bar -->
                            <div
                                style="position:absolute;top:10px;left:8px;right:8px;background:rgba(255,255,255,.12);backdrop-filter:blur(6px);border-radius:8px;padding:6px 8px;display:flex;align-items:center;gap:5px;border:1px solid rgba(255,255,255,.15)">
                                <i class="fa-solid fa-magnifying-glass"
                                    style="color:rgba(255,255,255,.6);font-size:8px"></i>
                                <span style="font-size:7px;color:rgba(255,255,255,.5)">Rechercher une station...</span>
                            </div>
                            <!-- station markers -->
                            <div style="position:absolute;top:38%;left:20%">
                                <div
                                    style="background:#FF6B35;border-radius:50% 50% 50% 0;width:18px;height:18px;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(255,107,53,.5)">
                                    <i class="fa-solid fa-gas-pump"
                                        style="color:#fff;font-size:7px;transform:rotate(45deg)"></i>
                                </div>
                            </div>
                            <div style="position:absolute;top:58%;left:58%">
                                <div
                                    style="background:#3B82F6;border-radius:50% 50% 50% 0;width:16px;height:16px;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(59,130,246,.5)">
                                    <i class="fa-solid fa-gas-pump"
                                        style="color:#fff;font-size:6px;transform:rotate(45deg)"></i>
                                </div>
                            </div>
                            <div style="position:absolute;top:25%;left:63%">
                                <div
                                    style="background:#8B5CF6;border-radius:50% 50% 50% 0;width:15px;height:15px;transform:rotate(-45deg);display:flex;align-items:center;justify-content:center;box-shadow:0 3px 8px rgba(139,92,246,.5)">
                                    <i class="fa-solid fa-wrench"
                                        style="color:#fff;font-size:5px;transform:rotate(45deg)"></i>
                                </div>
                            </div>
                            <!-- user location -->
                            <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%)">
                                <div
                                    style="width:14px;height:14px;background:#FF6B35;border-radius:50%;border:3px solid #fff;box-shadow:0 0 0 4px rgba(255,107,53,.25)">
                                </div>
                            </div>
                            <!-- bottom info card -->
                            <div
                                style="position:absolute;bottom:0;left:0;right:0;background:rgba(26,26,46,.95);backdrop-filter:blur(8px);border-radius:10px 10px 0 0;padding:8px 10px">
                                <div
                                    style="width:24px;height:3px;background:rgba(255,255,255,.2);border-radius:2px;margin:0 auto 7px">
                                </div>
                                <div
                                    style="display:flex;align-items:center;justify-content:space-between;margin-bottom:5px">
                                    <div style="font-size:7px;font-weight:700;color:#fff">Total Cocody Angré</div>
                                    <div
                                        style="background:#27AE60;border-radius:4px;padding:1px 5px;font-size:5.5px;color:#fff;font-weight:700">
                                        Ouvert</div>
                                </div>
                                <div style="display:flex;gap:8px">
                                    <div style="text-align:center">
                                        <div style="font-size:8.5px;font-weight:800;color:#FF6B35">615F</div>
                                        <div style="font-size:5.5px;color:rgba(255,255,255,.5)">Super</div>
                                    </div>
                                    <div style="text-align:center">
                                        <div style="font-size:8.5px;font-weight:800;color:#3B82F6">580F</div>
                                        <div style="font-size:5.5px;color:rgba(255,255,255,.5)">Gasoil</div>
                                    </div>
                                    <div style="margin-left:auto;display:flex;gap:4px">
                                        <div
                                            style="background:#FF6B35;border-radius:5px;padding:3px 7px;font-size:6px;color:#fff;font-weight:700;display:flex;align-items:center;gap:3px">
                                            <i class="fa-solid fa-route" style="font-size:5px"></i>Y aller</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- bottom nav -->
                        <div
                            style="background:#12121E;border-top:1px solid rgba(255,255,255,.06);display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Carte interactive</div>
                </div>

                <!-- ════════════════════════════════
           3. STATIONS & PRIX
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#F8FAFC;padding:0;overflow:hidden;display:flex;flex-direction:column">
                        <!-- header -->
                        <div style="background:#fff;padding:10px 10px 8px;border-bottom:1px solid #F0F0F0">
                            <div
                                style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                                <div style="font-size:10px;font-weight:800;color:#1E293B">Stations-service</div>
                                <div
                                    style="font-size:6.5px;color:#FF6B35;font-weight:600;display:flex;align-items:center;gap:2px">
                                    <i class="fa-solid fa-location-dot" style="font-size:7px"></i>Carte</div>
                            </div>
                            <div
                                style="background:#F5F5F5;border-radius:6px;padding:5px 7px;display:flex;align-items:center;gap:4px;margin-bottom:6px">
                                <i class="fa-solid fa-magnifying-glass" style="color:#94A3B8;font-size:7px"></i>
                                <span style="font-size:6.5px;color:#94A3B8">Rechercher une station...</span>
                            </div>
                            <div style="display:flex;gap:4px">
                                <div
                                    style="background:#FF6B35;border-radius:99px;padding:3px 8px;font-size:6px;color:#fff;font-weight:700">
                                    Toutes</div>
                                <div
                                    style="background:#F0F0F0;border-radius:99px;padding:3px 8px;font-size:6px;color:#64748B">
                                    Total</div>
                                <div
                                    style="background:#F0F0F0;border-radius:99px;padding:3px 8px;font-size:6px;color:#64748B">
                                    Shell</div>
                                <div
                                    style="background:#F0F0F0;border-radius:99px;padding:3px 8px;font-size:6px;color:#64748B">
                                    Petroci</div>
                            </div>
                        </div>
                        <!-- list -->
                        <div style="flex:1;overflow:hidden;padding:6px 8px;display:flex;flex-direction:column;gap:5px">
                            <!-- station card -->
                            <div style="background:#fff;border-radius:8px;padding:7px 8px;border:1px solid #F0F0F0">
                                <div style="display:flex;align-items:center;gap:5px;margin-bottom:5px">
                                    <div
                                        style="width:24px;height:24px;background:#FFF0E8;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-gas-pump" style="color:#FF6B35;font-size:9px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7.5px;font-weight:700">Total Cocody Angré</div>
                                        <div style="font-size:6px;color:#94A3B8"><i class="fa-solid fa-location-dot"
                                                style="font-size:5px"></i> 0.3 km · Abidjan</div>
                                    </div>
                                    <div style="font-size:7.5px;font-weight:800;color:#FF6B35">615F</div>
                                </div>
                                <div style="display:flex;gap:3px;margin-bottom:5px">
                                    <div style="background:#F0F0F0;border-radius:4px;padding:2px 5px;font-size:5.5px">
                                        Lavage</div>
                                    <div style="background:#F0F0F0;border-radius:4px;padding:2px 5px;font-size:5.5px">
                                        ATM</div>
                                    <div
                                        style="margin-left:auto;background:#E8F5E9;border-radius:4px;padding:2px 5px;font-size:5.5px;color:#27AE60;font-weight:700">
                                        Ouvert</div>
                                </div>
                                <div style="display:flex;gap:3px">
                                    <div
                                        style="flex:1;background:#FFF0E8;border-radius:5px;padding:4px;display:flex;align-items:center;justify-content:center;gap:3px;font-size:6px;color:#FF6B35;font-weight:700">
                                        <i class="fa-solid fa-route" style="font-size:6px"></i>Itinéraire</div>
                                    <div
                                        style="width:22px;height:22px;background:#EFF6FF;border-radius:5px;display:flex;align-items:center;justify-content:center">
                                        <i class="fa-solid fa-phone" style="color:#3B82F6;font-size:8px"></i></div>
                                </div>
                            </div>
                            <!-- station 2 -->
                            <div style="background:#fff;border-radius:8px;padding:7px 8px;border:1px solid #F0F0F0">
                                <div style="display:flex;align-items:center;gap:5px">
                                    <div
                                        style="width:24px;height:24px;background:#EFF6FF;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-gas-pump" style="color:#3B82F6;font-size:9px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7.5px;font-weight:700">Shell Plateau</div>
                                        <div style="font-size:6px;color:#94A3B8">0.7 km · Abidjan</div>
                                    </div>
                                    <div style="font-size:7.5px;font-weight:800;color:#FF6B35">620F</div>
                                </div>
                            </div>
                            <!-- station 3 -->
                            <div style="background:#fff;border-radius:8px;padding:7px 8px;border:1px solid #F0F0F0">
                                <div style="display:flex;align-items:center;gap:5px">
                                    <div
                                        style="width:24px;height:24px;background:#D1FAE5;border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-gas-pump" style="color:#10B981;font-size:9px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7.5px;font-weight:700">Petroci Yopougon</div>
                                        <div style="font-size:6px;color:#94A3B8">1.2 km · Abidjan</div>
                                    </div>
                                    <div style="font-size:7.5px;font-weight:800;color:#FF6B35">610F</div>
                                </div>
                            </div>
                        </div>
                        <!-- bottom nav -->
                        <div style="background:#fff;border-top:1px solid #F0F0F0;display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Stations & prix</div>
                </div>

                <!-- ════════════════════════════════
           4. GARAGES
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#141414;padding:0;overflow:hidden;display:flex;flex-direction:column">
                        <!-- header dark -->
                        <div style="background:#1E1E1E;padding:10px 10px 8px">
                            <div style="font-size:10px;font-weight:800;color:#fff;margin-bottom:6px">Garages & Services
                            </div>
                            <div
                                style="background:#252525;border-radius:6px;padding:5px 7px;display:flex;align-items:center;gap:4px;margin-bottom:6px">
                                <i class="fa-solid fa-magnifying-glass" style="color:#555;font-size:7px"></i>
                                <span style="font-size:6.5px;color:#555">Rechercher un garage...</span>
                            </div>
                            <!-- categories -->
                            <div style="display:flex;gap:4px;overflow:hidden">
                                <div
                                    style="background:#FF6B35;border-radius:8px;padding:5px;display:flex;flex-direction:column;align-items:center;gap:1px;flex-shrink:0;width:32px">
                                    <i class="fa-solid fa-screwdriver-wrench"
                                        style="color:#fff;font-size:9px"></i><span
                                        style="font-size:5px;color:#fff;font-weight:700">Tous</span></div>
                                <div
                                    style="background:#252525;border-radius:8px;padding:5px;display:flex;flex-direction:column;align-items:center;gap:1px;flex-shrink:0;width:32px">
                                    <i class="fa-solid fa-garage" style="color:#8B6914;font-size:9px"></i><span
                                        style="font-size:5px;color:#555">Garage</span></div>
                                <div
                                    style="background:#252525;border-radius:8px;padding:5px;display:flex;flex-direction:column;align-items:center;gap:1px;flex-shrink:0;width:32px">
                                    <i class="fa-solid fa-oil-can" style="color:#1565C0;font-size:9px"></i><span
                                        style="font-size:5px;color:#555">Vidange</span></div>
                                <div
                                    style="background:#252525;border-radius:8px;padding:5px;display:flex;flex-direction:column;align-items:center;gap:1px;flex-shrink:0;width:32px">
                                    <i class="fa-solid fa-car-wash" style="color:#00897B;font-size:9px"></i><span
                                        style="font-size:5px;color:#555">Lavage</span></div>
                            </div>
                        </div>
                        <!-- SOS -->
                        <div
                            style="background:#2A1A1A;border:1px solid rgba(255,107,53,.3);border-radius:8px;margin:6px 8px;padding:6px 8px;display:flex;align-items:center;gap:6px">
                            <div
                                style="width:22px;height:22px;background:rgba(255,107,53,.15);border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                <i class="fa-solid fa-bolt" style="color:#FF6B35;font-size:9px"></i></div>
                            <div style="flex:1">
                                <div style="font-size:6.5px;font-weight:700;color:#FF6B35">Assistance urgente</div>
                                <div style="font-size:5.5px;color:#777">Mécanicien disponible maintenant</div>
                            </div>
                            <div
                                style="background:#FF6B35;border-radius:5px;padding:3px 6px;font-size:6px;color:#fff;font-weight:700">
                                SOS</div>
                        </div>
                        <!-- garage cards -->
                        <div style="flex:1;overflow:hidden;padding:0 8px;display:flex;flex-direction:column;gap:5px">
                            <div style="background:#1E1E1E;border:1px solid #2A2A2A;border-radius:8px;padding:7px 8px">
                                <div style="display:flex;align-items:center;gap:5px;margin-bottom:5px">
                                    <div
                                        style="width:24px;height:24px;background:rgba(139,92,246,.15);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-wrench" style="color:#8B5CF6;font-size:9px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7.5px;font-weight:700;color:#fff">Garage Central Auto
                                        </div>
                                        <div style="font-size:6px;color:#555">0.5 km · ⭐ 4.9</div>
                                    </div>
                                    <div
                                        style="background:rgba(139,92,246,.15);border-radius:4px;padding:1px 5px;font-size:5.5px;color:#8B5CF6;font-weight:700">
                                        Garage</div>
                                </div>
                                <div style="font-size:7.5px;font-weight:800;color:#FF6B35">À partir de 5 000 F</div>
                            </div>
                            <div style="background:#1E1E1E;border:1px solid #2A2A2A;border-radius:8px;padding:7px 8px">
                                <div style="display:flex;align-items:center;gap:5px">
                                    <div
                                        style="width:24px;height:24px;background:rgba(21,101,192,.15);border-radius:6px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                        <i class="fa-solid fa-oil-can" style="color:#1565C0;font-size:9px"></i></div>
                                    <div style="flex:1">
                                        <div style="font-size:7.5px;font-weight:700;color:#fff">Flash Vidange Express
                                        </div>
                                        <div style="font-size:6px;color:#555">0.8 km · ⭐ 4.7</div>
                                    </div>
                                    <div
                                        style="background:rgba(21,101,192,.15);border-radius:4px;padding:1px 5px;font-size:5.5px;color:#1565C0;font-weight:700">
                                        Vidange</div>
                                </div>
                            </div>
                        </div>
                        <!-- bottom nav dark -->
                        <div
                            style="background:#12121E;border-top:1px solid rgba(255,255,255,.06);display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Garages</div>
                </div>

                <!-- ════════════════════════════════
           5. MON VÉHICULE
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#F8FAFC;padding:0;overflow:hidden;display:flex;flex-direction:column">
                        <!-- appbar -->
                        <div style="background:#fff;padding:10px 10px 0;border-bottom:1px solid #F0F0F0">
                            <div style="font-size:10px;font-weight:800;margin-bottom:8px;color:#1E293B">Toyota Corolla
                            </div>
                            <!-- vehicle info -->
                            <div
                                style="background:#F5F5F5;border-radius:8px;padding:7px 8px;display:flex;align-items:center;gap:6px;margin-bottom:8px">
                                <div
                                    style="width:28px;height:28px;background:#1E293B;border-radius:7px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                                    <i class="fa-solid fa-car" style="color:#fff;font-size:11px"></i></div>
                                <div>
                                    <div style="font-size:8px;font-weight:700">Toyota Corolla 2020</div>
                                    <div style="font-size:6px;color:#94A3B8">AB 1234 CI</div>
                                </div>
                            </div>
                            <!-- stats -->
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px;margin-bottom:8px">
                                <div style="background:#F5F5F5;border-radius:6px;padding:5px;text-align:center">
                                    <div style="font-size:5.5px;color:#94A3B8">Kilométrage</div>
                                    <div style="font-size:8px;font-weight:800">45 000</div>
                                </div>
                                <div style="background:#F5F5F5;border-radius:6px;padding:5px;text-align:center">
                                    <div style="font-size:5.5px;color:#94A3B8">Carburant</div>
                                    <div style="font-size:8px;font-weight:800">Essence</div>
                                </div>
                                <div style="background:#F5F5F5;border-radius:6px;padding:5px;text-align:center">
                                    <div style="font-size:5.5px;color:#94A3B8">Pleins</div>
                                    <div style="font-size:8px;font-weight:800">6</div>
                                </div>
                            </div>
                            <!-- tabs -->
                            <div style="display:flex;border-bottom:1px solid #F0F0F0">
                                <div
                                    style="flex:1;text-align:center;padding-bottom:6px;font-size:7px;font-weight:700;color:#FF6B35;border-bottom:2px solid #FF6B35">
                                    Documents</div>
                                <div style="flex:1;text-align:center;padding-bottom:6px;font-size:7px;color:#94A3B8">
                                    Entretiens</div>
                                <div style="flex:1;text-align:center;padding-bottom:6px;font-size:7px;color:#94A3B8">
                                    Carburant</div>
                            </div>
                        </div>
                        <!-- docs list -->
                        <div style="flex:1;overflow:hidden;padding:6px 8px;display:flex;flex-direction:column;gap:4px">
                            <div
                                style="background:#fff;border-radius:7px;padding:6px 8px;display:flex;align-items:center;border:1px solid #F0F0F0">
                                <div style="flex:1">
                                    <div style="font-size:7px;font-weight:700">Assurance NSIA</div>
                                    <div style="font-size:6px;color:#94A3B8">Expire le 15/04/2026</div>
                                </div>
                                <div
                                    style="background:#FFF8E1;border-radius:5px;padding:2px 6px;font-size:6px;color:#F59E0B;font-weight:700">
                                    Bientôt</div>
                            </div>
                            <div
                                style="background:#fff;border-radius:7px;padding:6px 8px;display:flex;align-items:center;border:1px solid #F0F0F0">
                                <div style="flex:1">
                                    <div style="font-size:7px;font-weight:700">Visite technique</div>
                                    <div style="font-size:6px;color:#94A3B8">Expire le 20/08/2026</div>
                                </div>
                                <div
                                    style="background:#E8F5E9;border-radius:5px;padding:2px 6px;font-size:6px;color:#27AE60;font-weight:700">
                                    Valide</div>
                            </div>
                            <div
                                style="background:#fff;border-radius:7px;padding:6px 8px;display:flex;align-items:center;border:1px solid #F0F0F0">
                                <div style="flex:1">
                                    <div style="font-size:7px;font-weight:700">Vignette 2026</div>
                                    <div style="font-size:6px;color:#94A3B8">Expire le 31/12/2026</div>
                                </div>
                                <div
                                    style="background:#E8F5E9;border-radius:5px;padding:2px 6px;font-size:6px;color:#27AE60;font-weight:700">
                                    Valide</div>
                            </div>
                        </div>
                        <!-- bottom nav -->
                        <div style="background:#fff;border-top:1px solid #F0F0F0;display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Mon véhicule</div>
                </div>

                <!-- ════════════════════════════════
           6. DOCUMENTS
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#F8FAFC;padding:0;overflow:hidden;display:flex;flex-direction:column">
                        <!-- appbar -->
                        <div style="background:#fff;padding:10px;border-bottom:1px solid #F0F0F0">
                            <div style="font-size:10px;font-weight:800;color:#1E293B;margin-bottom:8px">Ajouter un
                                document</div>
                            <!-- type selector -->
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px;margin-bottom:0">
                                <div style="background:#1E293B;border-radius:7px;padding:7px 4px;text-align:center">
                                    <i class="fa-solid fa-file"
                                        style="color:#fff;font-size:10px;display:block;margin-bottom:3px"></i>
                                    <div style="font-size:6px;color:#fff;font-weight:700">Carte Grise</div>
                                </div>
                                <div style="background:#F5F5F5;border-radius:7px;padding:7px 4px;text-align:center">
                                    <i class="fa-solid fa-shield-halved"
                                        style="color:#64748B;font-size:10px;display:block;margin-bottom:3px"></i>
                                    <div style="font-size:6px;color:#64748B">Assurance</div>
                                </div>
                                <div style="background:#F5F5F5;border-radius:7px;padding:7px 4px;text-align:center">
                                    <i class="fa-solid fa-id-card"
                                        style="color:#64748B;font-size:10px;display:block;margin-bottom:3px"></i>
                                    <div style="font-size:6px;color:#64748B">Permis</div>
                                </div>
                            </div>
                        </div>
                        <!-- form -->
                        <div
                            style="flex:1;overflow:hidden;padding:8px 10px;display:flex;flex-direction:column;gap:6px">
                            <div>
                                <div style="font-size:6.5px;font-weight:700;margin-bottom:3px">Numéro du document</div>
                                <div
                                    style="background:#F5F5F5;border:1px solid #EEEEEE;border-radius:7px;padding:6px 8px;font-size:6.5px;color:#AAAAAA">
                                    Ex: AB-123-CD</div>
                            </div>
                            <div>
                                <div style="font-size:6.5px;font-weight:700;margin-bottom:3px">Date d'expiration</div>
                                <div
                                    style="background:#F5F5F5;border:1px solid #EEEEEE;border-radius:7px;padding:6px 8px;font-size:6.5px;color:#AAAAAA;display:flex;justify-content:space-between">
                                    JJ/MM/AAAA <i class="fa-solid fa-calendar"
                                        style="color:#FF6B35;font-size:8px"></i></div>
                            </div>
                            <div>
                                <div style="font-size:6.5px;font-weight:700;margin-bottom:4px">Photos du document</div>
                                <div style="display:grid;grid-template-columns:1fr 1fr;gap:5px">
                                    <div
                                        style="background:#F5F5F5;border:1.5px dashed #DDD;border-radius:7px;padding:10px;text-align:center">
                                        <i class="fa-solid fa-camera"
                                            style="color:#AAAAAA;font-size:12px;display:block;margin-bottom:3px"></i>
                                        <div style="font-size:6px;font-weight:600">Recto</div>
                                        <div style="font-size:5.5px;color:#AAAAAA">Cliquer</div>
                                    </div>
                                    <div
                                        style="background:#F5F5F5;border:1.5px dashed #DDD;border-radius:7px;padding:10px;text-align:center">
                                        <i class="fa-solid fa-camera"
                                            style="color:#AAAAAA;font-size:12px;display:block;margin-bottom:3px"></i>
                                        <div style="font-size:6px;font-weight:600">Verso</div>
                                        <div style="font-size:5.5px;color:#AAAAAA">Cliquer</div>
                                    </div>
                                </div>
                            </div>
                            <!-- rappel toggle -->
                            <div
                                style="background:#F5F5F5;border-radius:7px;padding:6px 8px;display:flex;align-items:center;gap:5px">
                                <i class="fa-solid fa-bell" style="color:#FF6B35;font-size:9px"></i>
                                <div style="flex:1">
                                    <div style="font-size:6.5px;font-weight:700">Rappel automatique</div>
                                    <div style="font-size:5.5px;color:#94A3B8">30 jours avant expiration</div>
                                </div>
                                <div
                                    style="width:22px;height:13px;background:#FF6B35;border-radius:99px;position:relative">
                                    <div
                                        style="position:absolute;right:2px;top:2px;width:9px;height:9px;background:#fff;border-radius:50%">
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- button -->
                        <div style="padding:8px 10px;background:#fff;border-top:1px solid #F0F0F0">
                            <div
                                style="background:#FF6B35;border-radius:8px;padding:8px;text-align:center;font-size:7.5px;font-weight:700;color:#fff">
                                Enregistrer le document</div>
                        </div>
                    </div>
                    <div class="scl">Documents</div>
                </div>

                <!-- ════════════════════════════════
           7. STATISTIQUES
      ════════════════════════════════ -->
                <div class="sci">
                    <div class="scp"
                        style="background:#F8FAFC;padding:0;overflow:hidden;display:flex;flex-direction:column">
                        <!-- header with tabs -->
                        <div style="background:#fff;padding:10px 10px 0;border-bottom:1px solid #F0F0F0">
                            <div style="font-size:10px;font-weight:800;color:#1E293B;margin-bottom:8px">Statistiques
                            </div>
                            <div style="display:flex;border-bottom:1px solid #F0F0F0">
                                <div
                                    style="flex:1;text-align:center;padding-bottom:6px;font-size:7px;font-weight:700;color:#FF6B35;border-bottom:2px solid #FF6B35">
                                    ⛽ Carburant</div>
                                <div style="flex:1;text-align:center;padding-bottom:6px;font-size:7px;color:#94A3B8">🔧
                                    Entretiens</div>
                            </div>
                        </div>
                        <div style="flex:1;overflow:hidden;padding:6px 8px;display:flex;flex-direction:column;gap:5px">
                            <!-- KPIs -->
                            <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:4px">
                                <div
                                    style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                    <i class="fa-solid fa-gas-pump" style="color:#FF6B35;font-size:9px"></i>
                                    <div style="font-size:9px;font-weight:800;color:#FF6B35;margin-top:2px">232</div>
                                    <div style="font-size:5.5px;color:#94A3B8">Litres total</div>
                                </div>
                                <div
                                    style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                    <i class="fa-solid fa-money-bill" style="color:#FF6B35;font-size:9px"></i>
                                    <div style="font-size:9px;font-weight:800;color:#FF6B35;margin-top:2px">142k</div>
                                    <div style="font-size:5.5px;color:#94A3B8">FCFA total</div>
                                </div>
                                <div
                                    style="background:#fff;border-radius:7px;padding:6px 4px;text-align:center;border:1px solid #F0F0F0">
                                    <i class="fa-solid fa-arrow-trend-down" style="color:#27AE60;font-size:9px"></i>
                                    <div style="font-size:9px;font-weight:800;color:#27AE60;margin-top:2px">51</div>
                                    <div style="font-size:5.5px;color:#94A3B8">FCFA/km</div>
                                </div>
                            </div>
                            <!-- bar chart -->
                            <div style="background:#fff;border-radius:8px;padding:7px 8px;border:1px solid #F0F0F0">
                                <div style="font-size:7px;font-weight:700;margin-bottom:8px">Dépenses mensuelles</div>
                                <div style="display:flex;align-items:flex-end;gap:3px;height:52px;margin-bottom:4px">
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FFCDB5;border-radius:3px 3px 0 0;height:24px">
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FFCDB5;border-radius:3px 3px 0 0;height:28px">
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FFCDB5;border-radius:3px 3px 0 0;height:22px">
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FF6B35;border-radius:3px 3px 0 0;height:50px">
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FF6B35;border-radius:3px 3px 0 0;height:52px">
                                        </div>
                                    </div>
                                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px">
                                        <div
                                            style="width:100%;background:#FF6B35;border-radius:3px 3px 0 0;height:48px">
                                        </div>
                                    </div>
                                </div>
                                <div style="display:flex;gap:3px">
                                    <div style="flex:1;text-align:center;font-size:5px;color:#94A3B8">Oct</div>
                                    <div style="flex:1;text-align:center;font-size:5px;color:#94A3B8">Nov</div>
                                    <div style="flex:1;text-align:center;font-size:5px;color:#94A3B8">Déc</div>
                                    <div style="flex:1;text-align:center;font-size:5px;color:#94A3B8">Jan</div>
                                    <div style="flex:1;text-align:center;font-size:5px;color:#94A3B8">Fév</div>
                                    <div style="flex:1;text-align:center;font-size:5px;color:#FF6B35;font-weight:700">
                                        Mar</div>
                                </div>
                            </div>
                            <!-- top stations -->
                            <div style="background:#fff;border-radius:8px;padding:7px 8px;border:1px solid #F0F0F0">
                                <div style="font-size:7px;font-weight:700;margin-bottom:6px">Stations fréquentées</div>
                                <div style="display:flex;flex-direction:column;gap:5px">
                                    <div>
                                        <div style="display:flex;justify-content:space-between;margin-bottom:2px">
                                            <div style="font-size:6.5px;font-weight:500">Total Cocody</div>
                                            <div style="font-size:6.5px;font-weight:700;color:#FF6B35">48 800 F</div>
                                        </div>
                                        <div style="height:4px;background:#F0F0F0;border-radius:2px">
                                            <div style="height:4px;background:#FF6B35;border-radius:2px;width:68%">
                                            </div>
                                        </div>
                                    </div>
                                    <div>
                                        <div style="display:flex;justify-content:space-between;margin-bottom:2px">
                                            <div style="font-size:6.5px;font-weight:500">Shell Plateau</div>
                                            <div style="font-size:6.5px;font-weight:700;color:#FF6B35">21 525 F</div>
                                        </div>
                                        <div style="height:4px;background:#F0F0F0;border-radius:2px">
                                            <div style="height:4px;background:#FFCDB5;border-radius:2px;width:30%">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- bottom nav -->
                        <div style="background:#fff;border-top:1px solid #F0F0F0;display:flex;padding:4px 0">
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-house" style="font-size:9px"></i>Accueil</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-map" style="font-size:9px"></i>Carte</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#FF6B35">
                                <i class="fa-solid fa-car" style="font-size:9px"></i>Véhicules</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-gas-pump" style="font-size:9px"></i>Stations</div>
                            <div
                                style="flex:1;display:flex;flex-direction:column;align-items:center;gap:1px;font-size:5px;color:#94A3B8">
                                <i class="fa-solid fa-user" style="font-size:9px"></i>Profil</div>
                        </div>
                    </div>
                    <div class="scl">Statistiques</div>
                </div>

            </div><!-- end .sc-grid -->
        </div>
    </section>

    <!-- PLANS -->
    <section id="plans" class="plbg">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-crown"></i> Abonnement</div>
                <h2 class="stl">Choisissez votre <span>plan</span></h2>
                <p class="ss">Commencez gratuitement, passez en Premium quand vous êtes prêt.</p>
            </div>
            <div class="plg">
                <div class="plc">
                    <div class="pln mt">Gratuit</div>
                    <div class="plp">0 <span>FCFA</span></div>
                    <div class="plper">Pour toujours</div>
                    <ul class="plf">
                        <li><i class="fa-solid fa-check ck"></i>1 véhicule</li>
                        <li><i class="fa-solid fa-check ck"></i>Localisation stations</li>
                        <li><i class="fa-solid fa-check ck"></i>Prix carburant</li>
                        <li><i class="fa-solid fa-check ck"></i>Articles & conseils</li>
                        <li><i class="fa-solid fa-xmark cx"></i>Documents illimités</li>
                        <li><i class="fa-solid fa-xmark cx"></i>Alertes prix</li>
                        <li><i class="fa-solid fa-xmark cx"></i>Stats avancées</li>
                        <li><i class="fa-solid fa-xmark cx"></i>Sans publicité</li>
                    </ul><a href="#" class="btn"
                        style="width:100%;justify-content:center;border:2px solid var(--border);color:var(--muted)">Commencer</a>
                </div>
                <div class="plc ft">
                    <div class="plbadge">⭐ Plus populaire</div>
                    <div class="pln pt">Premium</div>
                    <div class="plp" style="color:#fff">1 500 <span style="color:rgba(255,255,255,.7)">FCFA</span>
                    </div>
                    <div class="plper">par mois</div>
                    <ul class="plf">
                        <li><i class="fa-solid fa-check ck"></i>Véhicules illimités</li>
                        <li><i class="fa-solid fa-check ck"></i>Documents illimités</li>
                        <li><i class="fa-solid fa-check ck"></i>Alertes prix carburant</li>
                        <li><i class="fa-solid fa-check ck"></i>Statistiques avancées</li>
                        <li><i class="fa-solid fa-check ck"></i>Carnet d'entretien complet</li>
                        <li><i class="fa-solid fa-check ck"></i>Sans publicité</li>
                        <li><i class="fa-solid fa-check ck"></i>Assistance prioritaire</li>
                        <li><i class="fa-solid fa-check ck"></i>Réductions partenaires</li>
                    </ul><a href="#" class="btn bp" style="width:100%;justify-content:center"><i
                            class="fa-solid fa-crown"></i> Passer en Premium</a>
                </div>
                <div class="plc">
                    <div class="pln pt">Premium Annuel</div>
                    <div class="plp">14 000 <span>FCFA</span></div>
                    <div class="plper">par an — <strong style="color:var(--ok)">2 mois offerts</strong></div>
                    <ul class="plf">
                        <li><i class="fa-solid fa-check ck"></i>Tout ce qu'inclut Premium</li>
                        <li><i class="fa-solid fa-check ck"></i>Économisez 22%</li>
                        <li><i class="fa-solid fa-check ck"></i>Nouvelles fonctionnalités en avant-première</li>
                        <li><i class="fa-solid fa-check ck"></i>Support dédié</li>
                        <li><i class="fa-solid fa-check ck"></i>Badge Premium exclusif</li>
                        <li style="visibility:hidden"><i class="fa-solid fa-check ck"></i>-</li>
                        <li style="visibility:hidden"><i class="fa-solid fa-check ck"></i>-</li>
                        <li style="visibility:hidden"><i class="fa-solid fa-check ck"></i>-</li>
                    </ul><a href="#" class="btn bp" style="width:100%;justify-content:center">Souscrire
                        annuellement</a>
                </div>
            </div>
        </div>
    </section>

    <!-- TESTIMONIALS -->
    <section class="tb">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-comment"></i> Avis</div>
                <h2 class="stl">Ce que disent nos <span>utilisateurs</span></h2>
            </div>
            <div class="tg">
                <div class="tc2">
                    <div class="ts">★★★★★</div>
                    <div class="tt">"Depuis GoCarbu, j'économise en moyenne 8 000 FCFA par mois sur mon
                        carburant. L'app me trouve toujours la station la moins chère autour de moi !"</div>
                    <div class="ta">
                        <div class="tav" style="background:linear-gradient(135deg,#FF6B35,#FF9A6C)">KA</div>
                        <div>
                            <div class="tn">Kouassi Aya</div>
                            <div class="tr">Commerçante, Abidjan-Cocody</div>
                        </div>
                    </div>
                </div>
                <div class="tc2">
                    <div class="ts">★★★★★</div>
                    <div class="tt">"Les rappels d'expiration de l'assurance m'ont sauvé deux fois. Et le carnet
                        d'entretien numérique est tellement pratique pour suivre ma voiture."</div>
                    <div class="ta">
                        <div class="tav" style="background:linear-gradient(135deg,#3B82F6,#1D4ED8)">BK</div>
                        <div>
                            <div class="tn">Bamba Koné</div>
                            <div class="tr">Chauffeur VTC, Bouaké</div>
                        </div>
                    </div>
                </div>
                <div class="tc2">
                    <div class="ts">★★★★☆</div>
                    <div class="tt">"L'appli de dépannage d'urgence m'a trouvé un garage à 2h du matin quand ma
                        voiture est tombée en panne. Vraiment indispensable !"</div>
                    <div class="ta">
                        <div class="tav" style="background:linear-gradient(135deg,#10B981,#059669)">NA</div>
                        <div>
                            <div class="tn">N'Guessan Ahou</div>
                            <div class="tr">Cadre, Yamoussoukro</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- PARTNERS CTA -->
    <section id="part" class="pcta">
        <div class="pi">
            <h2>Vous gérez une station ou un garage ?</h2>
            <p>Rejoignez le réseau GoCarbu et boostez votre visibilité. Des milliers d'automobilistes cherchent vos
                services chaque jour depuis l'application.</p>
            <div class="pb">
                <a href="proapp/index.html" class="btn bw blg"><i class="fa-solid fa-building"></i> Accéder à
                    l'Espace Pro</a>
                <a href="#" class="btn bwo blg"><i class="fa-solid fa-envelope"></i> Nous contacter</a>
            </div>
            <div class="pl2">
                <div class="plo">⛽ Station Pro — 12 500 F/mois</div>
                <div class="plo">⭐ Station Premium — 32 500 F/mois</div>
                <div class="plo">🔧 Garage Pro — 12 500 F/mois</div>
                <div class="plo">🏆 Garage Premium — 32 500 F/mois</div>
            </div>
        </div>
    </section>

    <!-- FAQ -->
    <section id="faq" class="fq">
        <div class="ct">
            <div class="tc">
                <div class="sbg"><i class="fa-solid fa-question"></i> FAQ</div>
                <h2 class="stl">Questions <span>fréquentes</span></h2>
            </div>
            <div class="fqg">
                <div class="fqi">
                    <div class="fqq" onclick="tFaq(this)"><span>L'application est-elle gratuite ?</span><i
                            class="fa-solid fa-plus"></i></div>
                    <div class="fqa">Oui, la version de base est entièrement gratuite et inclut la localisation de
                        stations, les prix carburant et la liste des garages. La version Premium à 1 500 FCFA/mois
                        débloque les fonctionnalités avancées.</div>
                </div>
                <div class="fqi">
                    <div class="fqq" onclick="tFaq(this)"><span>Comment les prix carburant sont-ils mis à jour
                            ?</span><i class="fa-solid fa-plus"></i></div>
                    <div class="fqa">Les prix sont mis à jour par les propriétaires de stations partenaires
                        directement depuis leur espace professionnel. Notre équipe vérifie les données régulièrement
                        pour garantir leur exactitude.</div>
                </div>
                <div class="fqi">
                    <div class="fqq" onclick="tFaq(this)"><span>Quelles villes sont couvertes ?</span><i
                            class="fa-solid fa-plus"></i></div>
                    <div class="fqa">Abidjan, Bouaké, Daloa, Yamoussoukro, San-Pédro, Korhogo, Man et Gagnoa. Nous
                        agrandissons notre réseau chaque mois.</div>
                </div>
                <div class="fqi">
                    <div class="fqq" onclick="tFaq(this)"><span>Comment fonctionne la connexion par SMS ?</span><i
                            class="fa-solid fa-plus"></i></div>
                    <div class="fqa">Entrez votre numéro de téléphone, recevez un code à 6 chiffres par SMS. Pas de
                        mot de passe à retenir. Compatible avec tous les opérateurs CI.</div>
                </div>
                <div class="fqi">
                    <div class="fqq" onclick="tFaq(this)"><span>Comment référencer mon établissement ?</span><i
                            class="fa-solid fa-plus"></i></div>
                    <div class="fqa">Visitez notre Espace Pro ou remplissez le formulaire de demande partenaire
                        depuis l'application. Notre équipe vous contacte dans les 48h.</div>
                </div>
            </div>
        </div>
    </section>

    @include('footer')

    <script>
        const nb = document.getElementById('nb');
        window.addEventListener('scroll', () => nb.classList.toggle('sc', scrollY > 50));

        function toggleMM() {
            document.getElementById('mm').classList.toggle('op')
        }

        function closeM() {
            document.getElementById('mm').classList.remove('op')
        }

        function tFaq(el) {
            el.parentElement.classList.toggle('op')
        }
        const band = document.querySelector('.sb-band');
        let done = false;
        new IntersectionObserver(e => {
            if (e[0].isIntersecting && !done) {
                done = true;
                document.querySelectorAll('[data-target]').forEach(el => {
                    const t = +el.dataset.target,
                        d = 2000,
                        s = performance.now();
                    (function u(n) {
                        const p = Math.min((n - s) / d, 1),
                            e2 = 1 - Math.pow(1 - p, 3),
                            v = Math.floor(e2 * t);
                        el.textContent = v >= 1000 ? v.toLocaleString('fr-FR') + '+' : v + (t < 20 ?
                            '' : '+');
                        if (p < 1) requestAnimationFrame(u)
                    })(s)
                })
            }
        }, {
            threshold: .3
        }).observe(band);
        document.querySelectorAll('a[href^="#"]').forEach(a => a.addEventListener('click', e => {
            const h = a.getAttribute('href');
            if (h === '#') return;
            e.preventDefault();
            document.querySelector(h)?.scrollIntoView({
                behavior: 'smooth'
            });
            closeM()
        }));
    </script>
</body>

</html>
