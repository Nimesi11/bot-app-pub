

export function MailingTable({ mailings, deleteMailing }) {
    return (
        <table className="table">
            <thead>
            <tr>
                <th scope="col">№</th>
                <th scope="col">Бот</th>
                <th scope="col">Рассылка</th>
                <th scope="col">Дата и время</th>
                <th scope="col">Действия</th>
            </tr>
            </thead>
            <tbody>
            {
                mailings.map((mailing, index) => {
                    return <tr key={index}>
                        <th scope="row">{index}</th>
                        <td>{mailing.filters.botName}</td>
                        <td>{mailing.name}</td>
                        <td>{mailing.time}</td>
                        <td>
                            <button type="button" className="btn btn-danger btn-sm"
                                    data-item-id={mailing.id}
                                    onClick={() => deleteMailing(parseInt(mailing.id, 10))}>Удалить
                            </button>
                            <a href={'/mailing/' + mailing.id + '/edit'} className="btn btn-info btn-sm"
                               target={'_blank'}>Редактировать</a>
                        </td>
                    </tr>;
                })
            }
            </tbody>
        </table>
    );
}