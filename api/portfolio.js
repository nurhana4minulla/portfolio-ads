module.exports = async function handler(req, res) {
  const baseUrl = (process.env.SUPABASE_URL || '').replace(/\/+$/, '');
  const key = process.env.SUPABASE_KEY || '';
  const url = `${baseUrl}/rest/v1/portfolio_store?id=eq.1`;

  const headers = {
    apikey: key,
    'Content-Type': 'application/json',
  };

  // Only add Bearer header if using a legacy JWT key (eyJ...)
  if (key.startsWith('eyJ')) {
    headers.Authorization = `Bearer ${key}`;
  }

  try {
    if (req.method === 'GET') {
      const r = await fetch(`${url}&select=data`, { headers });
      const rows = await r.json();
      if (!r.ok) return res.status(r.status).json(rows);
      return res.status(200).json(rows[0]?.data || {});
    }

    if (req.method === 'POST') {
      const { password, data } = req.body || {};
      if (password !== process.env.ADMIN_PASSWORD) {
        return res.status(401).json({ error: 'Invalid password' });
      }

      const r = await fetch(url, {
        method: 'PATCH',
        headers,
        body: JSON.stringify({ data }),
      });

      if (!r.ok) {
        const errText = await r.text();
        return res.status(r.status).json({ error: errText });
      }
      return res.status(200).json({ ok: true });
    }

    return res.status(405).json({ error: 'Method not allowed' });
  } catch (err) {
    return res.status(500).json({ error: err.message });
  }
};
