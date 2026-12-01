export default function LegalPageLayout({ title, subtitle, children }) {
  return (
    <div className="min-h-screen bg-gray-50 py-10 md:py-14 px-4">
      <div className="max-w-4xl mx-auto bg-white rounded-2xl border border-gray-100 p-6 sm:p-8 md:p-12">
        <div className="text-center mb-8">
          <h1 className="text-2xl sm:text-3xl font-bold text-gray-900 mb-2">{title}</h1>
          {subtitle && <p className="text-gray-500 text-sm">{subtitle}</p>}
        </div>
        {children}
      </div>
    </div>
  );
}
