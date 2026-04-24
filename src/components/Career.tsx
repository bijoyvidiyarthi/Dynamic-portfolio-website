import { useEffect, useState } from "react";
import { portfolioApi, type ApiEducation } from "../api/portfolioApi";
import "./styles/Career.css";

/**
 * Education timeline section, hydrated from the PHP API at /api/education.
 * Falls back to a small stub if the API is unreachable so the page never breaks.
 */
const FALLBACK: ApiEducation[] = [
  {
    id: -1,
    degree: "BBA (Pursuing)",
    institution: "University",
    field_of_study: "Accounting",
    year_start: "2023",
    year_end: "Present",
    grade: null,
    description: "Currently pursuing a Bachelor of Business Administration majoring in Accounting.",
    sort_order: 1,
  },
  {
    id: -2,
    degree: "HSC",
    institution: "College",
    field_of_study: "Business Studies",
    year_start: "2020",
    year_end: "2022",
    grade: "GPA 5.00",
    description: "Completed Higher Secondary Certificate in Business Studies with a perfect GPA of 5.00.",
    sort_order: 2,
  },
];

const Career = () => {
  const [items, setItems] = useState<ApiEducation[]>(FALLBACK);
  const [loaded, setLoaded] = useState(false);

  useEffect(() => {
    let cancelled = false;
    portfolioApi
      .education()
      .then((rows) => {
        if (cancelled) return;
        if (Array.isArray(rows) && rows.length > 0) setItems(rows);
        setLoaded(true);
      })
      .catch(() => {
        // keep fallback content; mark as loaded so we stop showing skeleton
        if (!cancelled) setLoaded(true);
      });
    return () => {
      cancelled = true;
    };
  }, []);

  return (
    <div className="career-section section-container">
      <div className="career-container">
        <h2>
          My education <span>&</span>
          <br /> journey
        </h2>
        <div className="career-info">
          <div className="career-timeline">
            <div className="career-dot"></div>
          </div>
          {items.map((item, idx) => {
            const years =
              item.year_end && item.year_end.toLowerCase() !== "present"
                ? `${item.year_start ?? ""} – ${item.year_end}`
                : item.year_start
                  ? `${item.year_start} – Present`
                  : idx === items.length - 1
                    ? "NOW"
                    : "—";
            return (
              <div className="career-info-box" key={item.id}>
                <div className="career-info-in">
                  <div className="career-role">
                    <h4>{item.degree}</h4>
                    <h5>
                      {item.institution}
                      {item.field_of_study ? ` · ${item.field_of_study}` : ""}
                    </h5>
                  </div>
                  <h3>{years}</h3>
                </div>
                <p>
                  {item.description ?? ""}
                  {item.grade ? ` (${item.grade})` : ""}
                </p>
              </div>
            );
          })}
          {!loaded && (
            <div className="career-info-box" style={{ opacity: 0.6 }}>
              <p>Loading…</p>
            </div>
          )}
        </div>
      </div>
    </div>
  );
};

export default Career;
