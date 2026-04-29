export function Table({columns, items, deleteAction, editAction}) {

    return <table className="table">
        <thead>
        <tr>
            {
                columns.map((column, index) => {
                    return <th key={index} scope="col">{column.name}</th>
                })
            }
        </tr>
        </thead>
        <tbody>
        {
            items.map((item, index) => {
                return <tr key={index}>
                    <th scope="row">{index}</th>
                    <td>{item.name}</td>
                    <td>{item.bot.name}</td>
                    <td>{item.enable ? 'Да' : 'Нет'}</td>
                    <td><a href={'/referral-system/' + item.id + '/referral-level/show'} target={"_blank"}>Уровни</a></td>
                    <td><a href={'/referral-system/' + item.id + '/referral-action'} target={"_blank"}>События</a></td>
                    <td><a href={'/referral-system/' + item.id + '/referral-tag'} target={"_blank"}>Теги</a></td>
                    <td>
                        <button type="button"
                                className="btn btn-info btn-sm"
                                onClick={() => editAction(parseInt(item.id, 10))}>Редактировать
                        </button>
                        <button type="button"
                                className="btn btn-danger btn-sm"
                                onClick={() => deleteAction(parseInt(item.id, 10))}>Удалить
                        </button>
                    </td>
                </tr>;
            })
        }
        </tbody>
    </table>;
}