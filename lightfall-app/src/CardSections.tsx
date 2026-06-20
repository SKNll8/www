import { useState } from 'react';
import BorderGlow from './BorderGlow';
import './CardSections.css';

declare global {
  interface Window { __INITIAL_DATA__?: { loggedIn?: boolean }; }
}

const features = [
  { icon: '\u{1F680}', title: '\u5FEB\u901F\u53D1\u5E03', desc: '\u76F4\u89C2\u7684\u7F16\u8F91\u5668\uFF0C\u652F\u6301\u4E00\u952E\u53D1\u5E03\u6587\u7AE0\u5230\u5E73\u53F0' },
  { icon: '\u{1F3F7}\uFE0F', title: '\u667A\u80FD\u5206\u7C7B', desc: '\u81EA\u52A8\u8BC6\u522B\u6587\u7AE0\u4E3B\u9898\uFF0C\u63A8\u8350\u76F8\u5173\u8BDD\u9898\u548C\u6807\u7B7E' },
  { icon: '\u{1F4AC}', title: '\u4E92\u52A8\u793E\u533A', desc: '\u8BC4\u8BBA\u3001\u70B9\u8D5E\u3001\u5206\u4EAB\uFF0C\u4E0E\u8BFB\u8005\u5EFA\u7ACB\u6DF1\u5EA6\u8FDE\u63A5' },
  { icon: '\u{1F4F1}', title: '\u54CD\u5E94\u5F0F\u8BBE\u8BA1', desc: '\u5168\u7AEF\u9002\u914D\uFF0C\u968F\u65F6\u968F\u5730\u9605\u8BFB\u548C\u521B\u4F5C' },
];

const faqItems = [
  { q: '\u5982\u4F55\u5F00\u59CB\u53D1\u5E03\u6587\u7AE0\uFF1F', a: '\u6CE8\u518C\u8D26\u53F7\u540E\uFF0C\u70B9\u51FB\u5BFC\u822A\u680F\u7684\u201C\u53D1\u8868\u6587\u7AE0\u201D\u6309\u94AE\u5373\u53EF\u5F00\u59CB\u3002\u6211\u4EEC\u63D0\u4F9B\u4E86\u7B80\u6D01\u7684\u7F16\u8F91\u754C\u9762\u4F9B\u60A8\u4F7F\u7528\u3002' },
  { q: '\u5982\u4F55\u7BA1\u7406\u6211\u7684\u6587\u7AE0\uFF1F', a: '\u767B\u5F55\u540E\u8FDB\u5165\u201C\u4E2A\u4EBA\u4E2D\u5FC3\u201D\u6216\u201C\u6211\u7684\u6587\u7AE0\u201D\u9875\u9762\uFF0C\u60A8\u53EF\u4EE5\u7F16\u8F91\u3001\u5220\u9664\u5DF2\u53D1\u5E03\u7684\u6587\u7AE0\u3002' },
  { q: '\u5FD8\u8BB0\u5BC6\u7801\u600E\u4E48\u529E\uFF1F', a: '\u5728\u767B\u5F55\u9875\u9762\u70B9\u51FB\u201C\u5FD8\u8BB0\u5BC6\u7801\uFF1F\u201D\u94FE\u63A5\uFF0C\u6309\u7167\u63D0\u793A\u64CD\u4F5C\u5373\u53EF\u91CD\u7F6E\u5BC6\u7801\u3002' },
  { q: '\u652F\u6301\u54EA\u4E9B\u6587\u7AE0\u683C\u5F0F\uFF1F', a: '\u652F\u6301\u56FE\u6587\u6DF7\u6392\uFF0C\u60A8\u53EF\u4EE5\u4E0A\u4F20\u56FE\u7247\u5E76\u4E0E\u6587\u5B57\u5185\u5BB9\u7EC4\u5408\uFF0C\u6253\u9020\u7CBE\u7F8E\u7684\u6587\u7AE0\u9875\u9762\u3002' },
];

const cardColors = ['#c084fc', '#f472b6', '#38bdf8'];

export default function CardSections() {
  const data = window.__INITIAL_DATA__;
  const loggedIn = data?.loggedIn ?? false;
  const [openIdx, setOpenIdx] = useState<number | null>(null);
  const toggleFaq = (i: number) => setOpenIdx(openIdx === i ? null : i);

  return (
    <>
      {/* Hero */}
      <section className="hero" style={{ background: 'transparent', color: '#fff', padding: '0 20px', textAlign: 'center' }}>
        <div className="hero-inner">
          <div className="hero-badge">{'\u535A\u5BA2\u5E73\u53F0'}</div>
          <h1>{'\u521B\u4F5C\u00B7\u5206\u4EAB\u00B7\u8FDE\u63A5'}</h1>
          <p>{'\u5F3A\u5927\u7684\u535A\u5BA2\u53D1\u5E03\u5E73\u53F0\uFF0C\u667A\u80FD\u5206\u7C7B\u7CFB\u7EDF\uFF0C\u968F\u65F6\u8BB0\u5F55\u4F60\u7684\u60F3\u6CD5'}</p>
          <div className="hero-btns">
            {loggedIn ? (
              <a href="article/file.php" className="btn-primary">{'\u5F00\u59CB\u521B\u4F5C \u2192'}</a>
            ) : (
              <a href="auth/Register.php" className="btn-primary">{'\u5F00\u59CB\u521B\u4F5C \u2192'}</a>
            )}
            <a href="article/file_list.php" className="btn-outline-light">{'\u63A2\u7D22\u6587\u7AE0'}</a>
          </div>
        </div>
      </section>

      {/* Features */}
      <section className="features-section">
        <div className="features-inner">
          <div className="features-header">
            <div className="badge">{'\u6838\u5FC3\u529F\u80FD'}</div>
            <h2>{'\u5F3A\u5927\u7279\u6027'}</h2>
          </div>
          <div className="features-grid">
            {features.map((f, i) => (
              <BorderGlow
                key={i}
                edgeSensitivity={35}
                glowColor="260 70 80"
                backgroundColor="rgba(255,255,255,0.08)"
                borderRadius={20}
                glowRadius={24}
                glowIntensity={1.0}
                coneSpread={30}
                colors={cardColors}
                fillOpacity={0.4}
              >
                <div className="feat-card-content">
                  <div className="feat-icon">{f.icon}</div>
                  <h3>{f.title}</h3>
                  <p>{f.desc}</p>
                </div>
              </BorderGlow>
            ))}
          </div>
        </div>
      </section>

      {/* FAQ */}
      <section className="faq-section">
        <div className="faq-inner">
          <div className="faq-header">
            <div className="badge">{'\u5E38\u89C1\u95EE\u9898'}</div>
            <h2>FAQ</h2>
          </div>
          <BorderGlow
            edgeSensitivity={25}
            glowColor="260 70 80"
            backgroundColor="rgba(255,255,255,0.06)"
            borderRadius={16}
            glowRadius={30}
            glowIntensity={0.9}
            coneSpread={25}
            colors={cardColors}
            fillOpacity={0.3}
          >
            <div className="accordion">
              {faqItems.map((item, i) => (
                <div key={i} className="accordion-item" style={{ borderBottom: i < faqItems.length - 1 ? '1px solid rgba(255,255,255,0.1)' : 'none' }}>
                  <button
                    className={'accordion-btn' + (openIdx === i ? ' active' : '')}
                    onClick={() => toggleFaq(i)}
                  >
                    {item.q}
                    <span className="arrow">{'\u25BC'}</span>
                  </button>
                  <div className={'accordion-panel' + (openIdx === i ? ' open' : '')}>
                    <div className="accordion-panel-inner">{item.a}</div>
                  </div>
                </div>
              ))}
            </div>
          </BorderGlow>
        </div>
      </section>

      {/* Contact */}
      <section className="contact-section">
        <div className="contact-inner">
          <div className="contact-header">
            <div className="badge">{'\u8054\u7CFB\u6211\u4EEC'}</div>
            <h2>{'\u4FDD\u6301\u8054\u7CFB'}</h2>
          </div>
          <div className="contact-grid">
            <BorderGlow
              edgeSensitivity={35}
              glowColor="260 70 80"
              backgroundColor="rgba(255,255,255,0.08)"
              borderRadius={16}
              glowRadius={20}
              glowIntensity={1.0}
              coneSpread={30}
              colors={cardColors}
              fillOpacity={0.4}
            >
              <div className="info-card-content">
                <div className="ico">{'\u2709\uFE0F'}</div>
                <div>
                  <h4>{'\u90AE\u7BB1'}</h4>
                  <p style={{ fontFamily: 'monospace', fontWeight: 700 }}>contact@blog.com</p>
                </div>
              </div>
            </BorderGlow>
            <BorderGlow
              edgeSensitivity={35}
              glowColor="260 70 80"
              backgroundColor="rgba(255,255,255,0.08)"
              borderRadius={16}
              glowRadius={20}
              glowIntensity={1.0}
              coneSpread={30}
              colors={cardColors}
              fillOpacity={0.4}
            >
              <div className="info-card-content">
                <div className="ico">{'\u{1F4DE}'}</div>
                <div>
                  <h4>{'\u7535\u8BDD'}</h4>
                  <p style={{ fontFamily: 'monospace', fontWeight: 700 }}>+86 123 4567 8900</p>
                </div>
              </div>
            </BorderGlow>
          </div>
        </div>
      </section>

      {/* Footer */}
      <footer className="footer">
        <div className="footer-wrap">
          <BorderGlow
            edgeSensitivity={25}
            glowColor="260 70 80"
            backgroundColor="rgba(255,255,255,0.10)"
            borderRadius={24}
            glowRadius={30}
            glowIntensity={0.9}
            coneSpread={25}
            colors={cardColors}
            fillOpacity={0.3}
            animated
          >
            <div className="footer-inner" style={{ background: 'none', border: 'none', borderRadius: 0, padding: 0, width: '100%', maxWidth: '100%' }}>
              <div className="footer-brand">
                <h4>{'\u535A\u5BA2\u5E73\u53F0'}</h4>
                <p>{'\u521B\u4F5C\u00B7\u5206\u4EAB\u00B7\u8FDE\u63A5'}</p>
              </div>
              <div className="footer-links">
                <a href="#">{'\u529F\u80FD\u7279\u6027'}</a>
                <a href="article/file_list.php">{'\u6587\u7AE0\u5217\u8868'}</a>
                <a href="#">{'\u5173\u4E8E\u6211\u4EEC'}</a>
              </div>
              <div className="footer-social">
                <a href="#">X</a>
                <a href="#">f</a>
                <a href="#">in</a>
                <a href="#">IG</a>
              </div>
              <hr className="footer-divider" />
              <div className="footer-meta">
                <p>&copy; {new Date().getFullYear()} {'\u535A\u5BA2\u5E73\u53F0. \u4FDD\u7559\u6240\u6709\u6743\u5229.'}</p>
                <div className="footer-meta-links">
                  <a href="#">{'\u9690\u79C1\u653F\u7B56'}</a>
                  <a href="#">{'\u670D\u52A1\u6761\u6B3E'}</a>
                  <a href="#">Cookie {'\u8BBE\u7F6E'}</a>
                </div>
              </div>
            </div>
          </BorderGlow>
        </div>
      </footer>
    </>
  );
}
