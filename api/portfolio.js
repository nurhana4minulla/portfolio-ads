export default async function handler(req, res) {
  const url = `${process.env.SUPABASE_URL}/rest/v1/portfolio_store?id=eq.1`;
  const headers = {
    apikey: process.env.SUPABASE_KEY,
    Authorization: `Bearer ${process.env.SUPABASE_KEY}`,
    'Content-Type': 'application/json',
  };

  // Load portfolio data
  if (req.method === 'GET') {
    const r = await fetch(`${url}&select=data`, { headers });
    const rows = await r.json();
    return res.status(200).json(rows[0]?.data || {});
  }

  // Save portfolio data (password-protected)
  if (req.method === 'POST') {
    const { password, data } = req.body;
    if (password !== process.env.ADMIN_PASSWORD) {
      return res.status(401).json({ error: 'Invalid password' });
    }

    const r = await fetch(url, {
      method: 'PATCH',
      headers,
      body: JSON.stringify({ data }),
    });

    if (!r.ok) return res.status(500).json({ error: 'Failed to save' });
    return res.status(200).json({ ok: true });
  }

  res.status(405).json({ error: 'Method not allowed' });
}
